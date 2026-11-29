<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\Entity\Entity\EntityFormDisplay;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\taxonomy\Entity\Term;
use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the node form changes: service groups (D6.8), one city per event.
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class NodeFormTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'filter',
    'text',
    'node',
    'options',
    'taxonomy',
    'insa_core',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('taxonomy_term');
    $this->installConfig(['system', 'filter', 'node', 'user']);
    $this->setUpCurrentUser([], ['administer nodes', 'bypass node access']);

    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    NodeType::create(['type' => 'event', 'name' => 'Event'])->save();
    Vocabulary::create(['vid' => 'city', 'name' => 'City'])->save();
    Term::create(['vid' => 'city', 'name' => 'Tartu'])->save();

    $fields = [
      ['service', 'field_summary', 'string_long', 1, [], 'string_textarea'],
      ['service', 'field_cost', 'string', 1, [], 'string_textfield'],
      ['service', 'field_city', 'entity_reference', -1, ['target_type' => 'taxonomy_term'], 'options_buttons'],
      ['event', 'field_city', 'entity_reference', -1, ['target_type' => 'taxonomy_term'], 'options_buttons'],
    ];
    $city_reference = [
      'handler' => 'default:taxonomy_term',
      'handler_settings' => ['target_bundles' => ['city' => 'city']],
    ];
    foreach ($fields as [$bundle, $name, $type, $cardinality, $settings, $widget]) {
      if (!FieldStorageConfig::loadByName('node', $name)) {
        FieldStorageConfig::create([
          'field_name' => $name,
          'entity_type' => 'node',
          'type' => $type,
          'cardinality' => $cardinality,
          'settings' => $settings,
        ])->save();
      }
      FieldConfig::create([
        'field_name' => $name,
        'entity_type' => 'node',
        'bundle' => $bundle,
        'label' => $name,
        'settings' => $type === 'entity_reference' ? $city_reference : [],
      ])->save();
      $display = EntityFormDisplay::load("node.$bundle.default") ?? EntityFormDisplay::create([
        'targetEntityType' => 'node',
        'bundle' => $bundle,
        'mode' => 'default',
        'status' => TRUE,
      ]);
      $display->setComponent($name, ['type' => $widget])->save();
    }
  }

  /**
   * The service form puts fields into the four groups, and hides empty ones.
   */
  public function testServiceFormGroups(): void {
    $form = $this->container->get('entity.form_builder')->getForm(Node::create(['type' => 'service']));

    foreach (['insa_basic', 'insa_questions', 'insa_more', 'insa_classification'] as $group) {
      $this->assertSame('fieldset', $form[$group]['#type'], $group);
      // Kept on a translator's form, where non-multilingual elements are
      // hidden (D12.7).
      $this->assertTrue($form[$group]['#multilingual'], $group);
    }
    $this->assertSame('insa_basic', $form['title']['#group']);
    $this->assertSame('insa_basic', $form['field_summary']['#group']);
    $this->assertSame('insa_questions', $form['field_cost']['#group']);
    $this->assertSame('insa_classification', $form['field_city']['#group']);
    $this->assertLessThan($form['insa_questions']['#weight'], $form['insa_basic']['#weight']);
    // This test service has neither details nor a counselling point.
    $this->assertFalse($form['insa_more']['#access']);
  }

  /**
   * An event's city is a single choice.
   */
  public function testEventCityIsSingleChoice(): void {
    $form = $this->container->get('entity.form_builder')->getForm(Node::create(['type' => 'event']));
    $widget = $form['field_city']['widget'];

    $this->assertSame('radios', $widget['#type']);
    $this->assertArrayHasKey('_none', $widget['#options']);
    $this->assertSame('_none', $widget['#default_value']);
  }

}
