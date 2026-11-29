<?php

declare(strict_types=1);

namespace Drupal\insa_core\EventSubscriber;

use Drupal\Core\Routing\AdminContext;
use Drupal\Core\Site\Settings;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Route;

/**
 * Adds the security headers the 2025 analysis found missing.
 *
 * Docs/SPEC.md, section 7: HSTS, Content-Security-Policy, Referrer-Policy and
 * Permissions-Policy. Core already sends X-Content-Type-Options and
 * X-Frame-Options.
 *
 * The Content-Security-Policy applies to the public pages. Administration
 * pages and the Canvas editor don't get it: the Canvas editor, CKEditor 5 and
 * Canvas previews rely on inline styles and frames (docs/DECISIONS.md, D9.4).
 */
final class SecurityHeadersSubscriber implements EventSubscriberInterface {

  /**
   * Stands for the nonce in the policy until the response leaves Drupal.
   *
   * The page cache stores responses with their headers, so the nonce can't be
   * set here: CspNonce replaces this placeholder with a fresh value on every
   * response, cached or not.
   */
  public const NONCE_PLACEHOLDER = 'insa-csp-nonce';

  /**
   * The policy for public pages: the site's own resources, plus Cloudflare.
   *
   * - Drupal's settings are a JSON data block, which a policy doesn't block.
   * - Cloudflare, in front of the public site, injects scripts at its edge:
   *   JavaScript Detections adds the policy's nonce to its inline script and
   *   loads the rest from /cdn-cgi/challenge-platform/ on the site's own
   *   domain; Web Analytics loads its beacon from static.cloudflareinsights.com
   *   and reports to /cdn-cgi/rum on the site's own domain
   *   (docs/DECISIONS.md, D15.3).
   */
  public const CONTENT_SECURITY_POLICY = "default-src 'self'; script-src 'self' 'nonce-" . self::NONCE_PLACEHOLDER . "' https://static.cloudflareinsights.com; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'";

  /**
   * Powerful browser features the site never uses are switched off.
   */
  public const PERMISSIONS_POLICY = 'camera=(), microphone=(), geolocation=(), payment=(), usb=()';

  /**
   * Send the origin, not the full URL, to other sites.
   */
  public const REFERRER_POLICY = 'strict-origin-when-cross-origin';

  /**
   * HSTS max-age in seconds, unless $settings['insa_hsts_max_age'] says else.
   */
  public const HSTS_MAX_AGE = 31536000;

  public function __construct(
    protected AdminContext $adminContext,
  ) {}

  /**
   * {@inheritdoc}
   *
   * @return array<string, array<int, string|int>>
   *   The subscribed events.
   */
  public static function getSubscribedEvents(): array {
    return [KernelEvents::RESPONSE => ['onResponse', -10]];
  }

  /**
   * Adds the headers to the main response.
   */
  public function onResponse(ResponseEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }
    $request = $event->getRequest();
    $headers = $event->getResponse()->headers;
    $headers->set('Referrer-Policy', self::REFERRER_POLICY);
    $headers->set('Permissions-Policy', self::PERMISSIONS_POLICY);

    $max_age = (int) Settings::get('insa_hsts_max_age', self::HSTS_MAX_AGE);
    if ($request->isSecure() && $max_age > 0) {
      $headers->set('Strict-Transport-Security', 'max-age=' . $max_age);
    }
    if (!$this->isEditorRoute($request)) {
      $headers->set('Content-Security-Policy', self::CONTENT_SECURITY_POLICY);
    }
  }

  /**
   * Whether the request is for an administration or Canvas editor page.
   */
  private function isEditorRoute(Request $request): bool {
    $route = $request->attributes->get('_route_object');
    if (!$route instanceof Route) {
      return FALSE;
    }
    // Canvas's editor and API routes (/canvas/...) aren't admin routes.
    return $this->adminContext->isAdminRoute($route) || str_starts_with($route->getPath(), '/canvas');
  }

}
