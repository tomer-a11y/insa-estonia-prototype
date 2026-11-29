<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\node\NodeInterface;

/**
 * Shows a service's optional details in an accordion, closed at first.
 *
 * Canvas maps fields only to props, and the accordion's text is its content
 * slot, so a content template can't fill it from the field. This block renders
 * the accordion component with the service's details field in that slot
 * (docs/DECISIONS.md, D11.1). Without details it renders nothing.
 */
#[Block(
  id: 'insa_service_details',
  admin_label: new TranslatableMarkup('More details'),
  category: new TranslatableMarkup('INSA'),
)]
final class ServiceDetailsBlock extends NodeRouteBlockBase {

  /**
   * {@inheritdoc}
   */
  protected function buildForNode(NodeInterface $node, CacheableMetadata $cacheability): array {
    if (!$node->hasField('field_details') || $node->get('field_details')->isEmpty()) {
      return [];
    }
    $details = $node->get('field_details')->first();
    if ($details === NULL || trim(strip_tags((string) $details->get('value')->getValue())) === '') {
      return [];
    }
    return [
      '#type' => 'component',
      '#component' => 'insa:accordion',
      '#props' => [
        'heading' => (string) $this->t('More details'),
        'open' => FALSE,
      ],
      '#slots' => [
        'content' => [
          '#type' => 'processed_text',
          '#text' => (string) $details->get('value')->getValue(),
          '#format' => (string) $details->get('format')->getValue(),
          '#langcode' => $node->language()->getId(),
        ],
      ],
    ];
  }

}
