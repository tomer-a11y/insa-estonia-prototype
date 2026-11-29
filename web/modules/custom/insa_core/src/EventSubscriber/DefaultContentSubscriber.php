<?php

declare(strict_types=1);

namespace Drupal\insa_core\EventSubscriber;

use Drupal\Core\DefaultContent\PreExportEvent;
use Drupal\node\NodeInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Keeps the publication date of news items in the site recipe's content.
 *
 * Core's content exporter leaves out "created" dates, so imported content is
 * created at install time. News items are dated by nature, and "Latest news"
 * on the home page lists them by that date, so their dates are exported
 * (docs/DECISIONS.md, D11.5).
 */
final class DefaultContentSubscriber implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [PreExportEvent::class => 'preExport'];
  }

  /**
   * Marks the created date of news items as exportable.
   */
  public function preExport(PreExportEvent $event): void {
    if ($event->entity instanceof NodeInterface && $event->entity->bundle() === 'news') {
      $event->setExportable('created', TRUE);
    }
  }

}
