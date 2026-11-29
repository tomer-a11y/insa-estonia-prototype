<?php

declare(strict_types=1);

namespace Drupal\insa_core\Hook;

use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\field\FieldConfigInterface;

/**
 * Views hooks of insa_core.
 */
final class ViewsHooks {

  use StringTranslationTrait;

  public function __construct(
    private readonly EntityFieldManagerInterface $entityFieldManager,
  ) {}

  /**
   * Implements hook_views_data_alter().
   *
   * Offers the "by key" filter (insa_term_key) for every node field that
   * references terms of a single vocabulary with field_key.
   *
   * @param array<string, array<string, mixed>> $data
   *   The Views data.
   */
  #[Hook('views_data_alter')]
  public function viewsDataAlter(array &$data): void {
    foreach ($this->entityFieldManager->getFieldMapByFieldType('entity_reference')['node'] ?? [] as $field_name => $info) {
      $table = 'node__' . $field_name;
      if (!isset($data[$table])) {
        continue;
      }
      $vocabulary = $this->keyedVocabulary($field_name, $info['bundles']);
      if ($vocabulary === NULL) {
        continue;
      }
      $data[$table][$field_name . '_insa_key'] = [
        'title' => $this->t('@field (by key)', ['@field' => $field_name]),
        'help' => $this->t('Filters by the field_key of the referenced term, so URLs carry stable keys instead of term IDs.'),
        'filter' => [
          'id' => 'insa_term_key',
          'field' => $field_name . '_target_id',
          'vocabulary' => $vocabulary,
        ],
      ];
    }
  }

  /**
   * Returns the one vocabulary a node field references, if it has field_key.
   *
   * @param string $field_name
   *   The field name.
   * @param string[] $bundles
   *   The node bundles that have the field.
   *
   * @return string|null
   *   The vocabulary ID, or NULL if the field doesn't reference exactly one
   *   vocabulary with field_key.
   */
  private function keyedVocabulary(string $field_name, array $bundles): ?string {
    $vocabularies = [];
    foreach ($bundles as $bundle) {
      $field = $this->entityFieldManager->getFieldDefinitions('node', $bundle)[$field_name] ?? NULL;
      if (!$field instanceof FieldConfigInterface || $field->getSetting('target_type') !== 'taxonomy_term') {
        return NULL;
      }
      foreach ($field->getSetting('handler_settings')['target_bundles'] ?? [] as $vid) {
        $vocabularies[$vid] = $vid;
      }
    }
    if (count($vocabularies) !== 1) {
      return NULL;
    }
    $vid = reset($vocabularies);
    $term_fields = $this->entityFieldManager->getFieldDefinitions('taxonomy_term', $vid);
    return isset($term_fields['field_key']) ? $vid : NULL;
  }

}
