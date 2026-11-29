<?php

declare(strict_types=1);

namespace Drupal\insa_core\StackMiddleware;

use Drupal\insa_core\EventSubscriber\SecurityHeadersSubscriber;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * Gives every response's Content-Security-Policy a fresh nonce.
 *
 * Runs outside the page cache, so cached pages get a new nonce too: the cache
 * stores the policy with SecurityHeadersSubscriber::NONCE_PLACEHOLDER, and
 * this replaces it on the way out. Cloudflare reads the nonce from the header
 * and adds it to the script it injects (docs/DECISIONS.md, D15.3).
 */
final class CspNonce implements HttpKernelInterface {

  public function __construct(
    private readonly HttpKernelInterface $httpKernel,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function handle(Request $request, int $type = self::MAIN_REQUEST, bool $catch = TRUE): Response {
    $response = $this->httpKernel->handle($request, $type, $catch);
    $policy = $response->headers->get('Content-Security-Policy');
    if (is_string($policy) && str_contains($policy, SecurityHeadersSubscriber::NONCE_PLACEHOLDER)) {
      $nonce = base64_encode(random_bytes(18));
      $response->headers->set('Content-Security-Policy', str_replace(SecurityHeadersSubscriber::NONCE_PLACEHOLDER, $nonce, $policy));
    }
    return $response;
  }

}
