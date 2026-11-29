<?php

declare(strict_types=1);

namespace Drupal\insa_core\Hook;

use Drupal\Core\Entity\ContentEntityFormInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\FieldConfigInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Element;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\insa_core\Plugin\Validation\Constraint\ImportableModerationStateConstraint;

/**
 * Field constraints and node form changes of the content model.
 *
 * Covers what field configuration can't express (docs/DECISIONS.md, D4.5,
 * D5.8 and D6.8), and lets published sample content be imported (D11.3).
 */
final class ContentModelHooks {

  use StringTranslationTrait;

  /**
   * Groups of the service form, in the order of the service page (D6.8).
   */
  private const SERVICE_FORM_GROUPS = [
    'insa_basic' => ['title', 'field_summary', 'field_image'],
    'insa_questions' => [
      'field_audience_text',
      'field_benefit_text',
      'field_cost',
      'field_next_step_label',
      'field_next_step_url',
      'field_next_step_type',
    ],
    'insa_more' => ['field_details', 'field_counselling_point'],
    'insa_classification' => [
      'field_life_situation',
      'field_target_group',
      'field_language_level',
      'field_format',
      'field_city',
      'field_featured',
    ],
  ];

  /**
   * Implements hook_validation_constraint_alter().
   *
   * Lets new entities that are being synced, such as imported sample content,
   * keep their moderation state (D11.3).
   *
   * @param array<string, array<string, mixed>> $definitions
   *   The validation constraint definitions.
   */
  #[Hook('validation_constraint_alter')]
  public function validationConstraintAlter(array &$definitions): void {
    if (isset($definitions['ModerationState'])) {
      $definitions['ModerationState']['class'] = ImportableModerationStateConstraint::class;
    }
  }

  /**
   * Implements hook_entity_bundle_field_info_alter().
   *
   * @param array<string, \Drupal\Core\Field\FieldDefinitionInterface> $fields
   *   The bundle's field definitions.
   * @param \Drupal\Core\Entity\EntityTypeInterface $entity_type
   *   The entity type.
   * @param string $bundle
   *   The bundle.
   */
  #[Hook('entity_bundle_field_info_alter')]
  public function entityBundleFieldInfoAlter(array &$fields, EntityTypeInterface $entity_type, string $bundle): void {
    $type = $entity_type->id();
    // A service summary is two sentences, at most 300 characters (spec 3).
    if ($type === 'node' && $bundle === 'service' && ($fields['field_summary'] ?? NULL) instanceof FieldConfigInterface) {
      $fields['field_summary']->addPropertyConstraints('value', ['Length' => ['max' => 300]]);
    }
    // An event has one city; the storage is shared with services (D5.3).
    if ($type === 'node' && $bundle === 'event' && ($fields['field_city'] ?? NULL) instanceof FieldConfigInterface) {
      $fields['field_city']->addConstraint('Count', ['max' => 1]);
    }
    // Term keys: lowercase letters, digits and underscores, unique within the
    // vocabulary (D4.5).
    if ($type === 'taxonomy_term' && ($fields['field_key'] ?? NULL) instanceof FieldConfigInterface) {
      $fields['field_key']->addPropertyConstraints('value', [
        'Regex' => [
          'pattern' => '/^[a-z0-9_]+$/',
          'message' => 'Use only lowercase letters, digits and underscores.',
        ],
      ]);
      $fields['field_key']->addConstraint('InsaUniqueTermKey');
    }
  }

  /**
   * Implements hook_form_BASE_FORM_ID_alter() for node_form.
   *
   * @param array<string, mixed> $form
   *   The form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The form state.
   * @param string $form_id
   *   The form ID.
   */
  #[Hook('form_node_form_alter')]
  public function formNodeFormAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    $form_object = $form_state->getFormObject();
    if (!$form_object instanceof ContentEntityFormInterface) {
      return;
    }
    $bundle = $form_object->getEntity()->bundle();
    if ($bundle === 'service') {
      $this->groupServiceForm($form);
    }
    if ($bundle === 'event') {
      $this->singleCity($form);
    }
  }

  /**
   * Puts the service form's fields into labelled groups (D6.8).
   *
   * @param array<string, mixed> $form
   *   The service form.
   */
  private function groupServiceForm(array &$form): void {
    $titles = [
      'insa_basic' => $this->t('Basic information'),
      'insa_questions' => $this->t('Four questions'),
      'insa_more' => $this->t('More information and contact'),
      'insa_classification' => $this->t('Classification'),
    ];
    $weight = -100;
    foreach (self::SERVICE_FORM_GROUPS as $group => $fields) {
      $form[$group] = [
        '#type' => 'fieldset',
        '#title' => $titles[$group],
        '#weight' => $weight,
        '#attributes' => ['class' => ['insa-form-group']],
        // A translator's form (no edit access to the source) hides every
        // element Content Translation doesn't know as multilingual, and the
        // fields render inside these groups. The fields themselves are still
        // checked one by one; empty groups are hidden after the build
        // (docs/DECISIONS.md, D12.7).
        '#multilingual' => TRUE,
      ];
      $weight += 10;
      foreach ($fields as $field) {
        if (isset($form[$field])) {
          $form[$field]['#group'] = $group;
        }
      }
    }
    $form['#after_build'][] = [self::class, 'hideEmptyServiceGroups'];
  }

  /**
   * Hides groups whose fields are all hidden, as on translation forms.
   *
   * @param array<string, mixed> $form
   *   The built form.
   *
   * @return array<string, mixed>
   *   The form.
   */
  public static function hideEmptyServiceGroups(array $form): array {
    foreach (self::SERVICE_FORM_GROUPS as $group => $fields) {
      $visible = FALSE;
      foreach ($fields as $field) {
        if (isset($form[$field]) && Element::isVisibleElement($form[$field])) {
          $visible = TRUE;
          break;
        }
      }
      if (isset($form[$group]) && !$visible) {
        $form[$group]['#access'] = FALSE;
      }
    }
    return $form;
  }

  /**
   * Lets an event have one city: radio buttons instead of checkboxes (D5.3).
   *
   * @param array<string, mixed> $form
   *   The event form.
   */
  private function singleCity(array &$form): void {
    if (($form['field_city']['widget']['#type'] ?? NULL) !== 'checkboxes') {
      return;
    }
    $widget = &$form['field_city']['widget'];
    $default = (array) ($widget['#default_value'] ?? []);
    $widget['#type'] = 'radios';
    $widget['#options'] = ['_none' => $this->t('- None -')] + $widget['#options'];
    $widget['#default_value'] = $default === [] ? '_none' : reset($default);
  }

}
