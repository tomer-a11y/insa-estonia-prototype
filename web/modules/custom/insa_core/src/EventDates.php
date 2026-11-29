<?php

declare(strict_types=1);

namespace Drupal\insa_core;

use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\datetime_range\Plugin\Field\FieldType\DateRangeItem;
use Drupal\node\NodeInterface;

/**
 * Writes event dates and languages out as text, in the current language.
 *
 * Used by the event teaser (theme insa) and the event details block, so an
 * event reads the same in lists and on its own page.
 */
final class EventDates {

  public function __construct(
    protected DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * Writes a date range out, for example "12.03.2027, 17:00–19:00".
   *
   * The numeric day.month.year form reads the same in Estonian and Russian and
   * avoids grammatical forms of month names (docs/DECISIONS.md, D8.5).
   *
   * @param mixed $item
   *   A daterange field item, or NULL.
   *
   * @return string
   *   The date range as text, or an empty string.
   */
  public function text(mixed $item): string {
    if (!$item instanceof DateRangeItem || $item->get('start_date')->getValue() === NULL) {
      return '';
    }
    $start = $item->get('start_date')->getValue()->getTimestamp();
    $text = $this->dateFormatter->format($start, 'custom', 'd.m.Y, H:i');
    $end_date = $item->get('end_date')->getValue();
    if ($end_date !== NULL) {
      $end = $end_date->getTimestamp();
      $same_day = $this->dateFormatter->format($start, 'custom', 'Y-m-d') === $this->dateFormatter->format($end, 'custom', 'Y-m-d');
      $text .= '–' . $this->dateFormatter->format($end, 'custom', $same_day ? 'H:i' : 'd.m.Y, H:i');
    }
    return $text;
  }

  /**
   * Returns the event's languages as translated option labels.
   *
   * @return string[]
   *   The labels.
   */
  public function languageLabels(NodeInterface $node): array {
    if (!$node->hasField('field_event_language')) {
      return [];
    }
    $field = $node->get('field_event_language');
    $options = options_allowed_values($field->getFieldDefinition()->getFieldStorageDefinition(), $node);
    $labels = [];
    foreach ($field as $item) {
      $value = (string) $item->get('value')->getValue();
      $labels[] = (string) ($options[$value] ?? $value);
    }
    return $labels;
  }

}
