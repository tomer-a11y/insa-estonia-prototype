<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\insa_core\EventSubscriber\SecurityHeadersSubscriber;
use Drupal\insa_core\StackMiddleware\CspNonce;
use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Route;

/**
 * Tests the security headers (docs/SPEC.md, section 7; D9.4).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class SecurityHeadersTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'insa_core'];

  /**
   * The subscriber is registered for responses.
   */
  public function testSubscriberIsRegistered(): void {
    $listeners = $this->container->get('event_dispatcher')->getListeners(KernelEvents::RESPONSE);
    $classes = array_map(static fn (mixed $listener): string => is_array($listener) && is_object($listener[0]) ? get_class($listener[0]) : '', $listeners);
    $this->assertContains(SecurityHeadersSubscriber::class, $classes);
  }

  /**
   * A public page over HTTPS gets every header.
   */
  public function testPublicPageOverHttps(): void {
    $headers = $this->headersFor('https://example.com/teenused', new Route('/teenused'));

    $this->assertSame(SecurityHeadersSubscriber::CONTENT_SECURITY_POLICY, $headers->get('Content-Security-Policy'));
    $this->assertSame('strict-origin-when-cross-origin', $headers->get('Referrer-Policy'));
    $this->assertSame(SecurityHeadersSubscriber::PERMISSIONS_POLICY, $headers->get('Permissions-Policy'));
    $this->assertSame('max-age=31536000', $headers->get('Strict-Transport-Security'));
    $this->assertStringNotContainsString("'unsafe-inline'", SecurityHeadersSubscriber::CONTENT_SECURITY_POLICY);
    // Cloudflare's injected scripts: a nonce for its inline script, and the
    // Web Analytics beacon's host (D15.3).
    $this->assertStringContainsString("script-src 'self' 'nonce-" . SecurityHeadersSubscriber::NONCE_PLACEHOLDER . "' https://static.cloudflareinsights.com;", SecurityHeadersSubscriber::CONTENT_SECURITY_POLICY);
  }

  /**
   * Every response gets a fresh nonce, also when the policy comes from cache.
   */
  public function testNonceIsFreshOnEveryResponse(): void {
    $this->assertTrue($this->container->has(CspNonce::class), 'The middleware is registered.');
    $cached = new class implements HttpKernelInterface {

      /**
       * {@inheritdoc}
       */
      public function handle(Request $request, int $type = self::MAIN_REQUEST, bool $catch = TRUE): Response {
        $response = new Response();
        $response->headers->set('Content-Security-Policy', SecurityHeadersSubscriber::CONTENT_SECURITY_POLICY);
        return $response;
      }

    };
    $middleware = new CspNonce($cached);
    $first = (string) $middleware->handle(Request::create('/'))->headers->get('Content-Security-Policy');
    $second = (string) $middleware->handle(Request::create('/'))->headers->get('Content-Security-Policy');

    $this->assertStringNotContainsString(SecurityHeadersSubscriber::NONCE_PLACEHOLDER, $first);
    $this->assertMatchesRegularExpression("#script-src 'self' 'nonce-[A-Za-z0-9+/]{24}' #", $first);
    $this->assertNotSame($first, $second);
  }

  /**
   * HSTS is only sent over HTTPS, and not when switched off in settings.
   */
  public function testHstsOnlyOverHttpsAndWhenEnabled(): void {
    $this->assertFalse($this->headersFor('http://example.com/teenused', new Route('/teenused'))->has('Strict-Transport-Security'));
    $this->setSetting('insa_hsts_max_age', 0);
    $this->assertFalse($this->headersFor('https://example.com/teenused', new Route('/teenused'))->has('Strict-Transport-Security'));
  }

  /**
   * Administration pages and the Canvas editor get no Content-Security-Policy.
   */
  public function testEditorRoutesHaveNoContentSecurityPolicy(): void {
    $admin = $this->headersFor('https://example.com/admin/content', new Route('/admin/content', [], [], ['_admin_route' => TRUE]));
    $canvas = $this->headersFor('https://example.com/canvas/editor/canvas_page/1', new Route('/canvas/editor/{entity_type}/{entity}'));

    $this->assertFalse($admin->has('Content-Security-Policy'));
    $this->assertFalse($canvas->has('Content-Security-Policy'));
    $this->assertSame('strict-origin-when-cross-origin', $canvas->get('Referrer-Policy'));
  }

  /**
   * Runs the subscriber on a response to a request with a route.
   */
  private function headersFor(string $uri, Route $route): ResponseHeaderBag {
    $request = Request::create($uri);
    $request->attributes->set('_route_object', $route);
    $event = new ResponseEvent($this->container->get('http_kernel'), $request, HttpKernelInterface::MAIN_REQUEST, new Response());
    $this->container->get(SecurityHeadersSubscriber::class)->onResponse($event);
    return $event->getResponse()->headers;
  }

}
