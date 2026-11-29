<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\link\LinkItemInterface;
use Drupal\node\NodeInterface;

/**
 * Shows the page's main action: "What to do now?".
 *
 * Canvas maps the next step's text and link, but not its type: the type is a
 * list field and the next-step component's prop an enum, which Canvas won't
 * map. Whether the link leads to another site can't be mapped either. This
 * block renders the next-step component from (docs/DECISIONS.md, D10.3):
 * - a service: its three next-step fields;
 * - an event: its registration link, if it has one.
 */
#[Block(
  id: 'insa_next_step',
  admin_label: new TranslatableMarkup('Next step'),
  category: new TranslatableMarkup('INSA'),
)]
final class NextStepBlock extends NodeRouteBlockBase {

  /**
   * {@inheritdoc}
   */
  protected function buildForNode(NodeInterface $node, CacheableMetadata $cacheability): array {
    if ($node->hasField('field_next_step_url')) {
      $link = $node->get('field_next_step_url')->first();
      $label = (string) $node->get('field_next_step_label')->getString();
      $type = $node->hasField('field_next_step_type') ? (string) $node->get('field_next_step_type')->getString() : '';
    }
    elseif ($node->hasField('field_registration_url')) {
      $link = $node->get('field_registration_url')->first();
      $label = $link instanceof LinkItemInterface && $link->get('title')->getValue() ? (string) $link->get('title')->getValue() : (string) $this->t('Register for the event');
      $type = 'register';
    }
    else {
      return [];
    }
    if (!$link instanceof LinkItemInterface || $label === '') {
      return [];
    }
    $url = $link->getUrl();
    $generated = $url->toString(TRUE);
    $cacheability->addCacheableDependency($generated);
    return [
      '#type' => 'component',
      '#component' => 'insa:next-step',
      '#props' => [
        'label' => $label,
        'url' => $generated->getGeneratedUrl(),
        'type' => in_array($type, ['register', 'apply', 'contact', 'read'], TRUE) ? $type : 'read',
        'is_external' => $url->isExternal(),
      ],
    ];
  }

}
