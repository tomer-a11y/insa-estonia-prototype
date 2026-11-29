<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\insa_core\EventDates;
use Drupal\node\NodeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shows an event's date, venue and languages on its own page.
 *
 * Canvas can map the venue and the language labels, but can't write a date
 * range out as text. This block renders the event-card component without the
 * title and link that the page itself provides (docs/DECISIONS.md, D10.3).
 */
#[Block(
  id: 'insa_event_details',
  admin_label: new TranslatableMarkup('Event details'),
  category: new TranslatableMarkup('INSA'),
)]
final class EventDetailsBlock extends NodeRouteBlockBase {

  /**
   * Writes event dates and languages out as text.
   */
  protected EventDates $eventDates;

  /**
   * Creates the block with its services.
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   *   The service container.
   * @param array<string, mixed> $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    $block = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $block->eventDates = $container->get(EventDates::class);
    return $block;
  }

  /**
   * {@inheritdoc}
   */
  protected function buildForNode(NodeInterface $node, CacheableMetadata $cacheability): array {
    if ($node->bundle() !== 'event') {
      return [];
    }
    $props = [
      'date_text' => $this->eventDates->text($node->get('field_date')->first()),
      'venue' => (string) $node->get('field_venue')->getString(),
      'language_badges' => $this->eventDates->languageLabels($node),
    ];
    return [
      '#type' => 'component',
      '#component' => 'insa:event-card',
      '#props' => array_filter($props, static fn (mixed $value): bool => $value !== '' && $value !== []),
    ];
  }

}
