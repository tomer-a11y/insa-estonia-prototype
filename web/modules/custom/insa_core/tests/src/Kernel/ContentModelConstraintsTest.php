<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\Entity\FieldableEntityInterface;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\taxonomy\Entity\Term;
use Drupal\taxonomy\Entity\Vocabulary;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the constraints configuration can't express (D4.5, D5.8).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class ContentModelConstraintsTest extends KernelTestBase {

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
    $this->installConfig(['system', 'filter', 'node']);

    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    NodeType::create(['type' => 'event', 'name' => 'Event'])->save();
    Vocabulary::create(['vid' => 'city', 'name' => 'City'])->save();
    Vocabulary::create(['vid' => 'service_format', 'name' => 'Format'])->save();

    $this->addField('taxonomy_term', ['city', 'service_format'], 'field_key', 'string');
    $this->addField('node', ['service'], 'field_summary', 'string_long');
    $this->addField('node', ['service', 'event'], 'field_city', 'entity_reference', -1, ['target_type' => 'taxonomy_term']);
  }

  /**
   * A service summary is at most 300 characters.
   */
  public function testServiceSummaryLength(): void {
    $this->assertSame([], $this->violations($this->service(['field_summary' => str_repeat('a', 300)]), 'field_summary'));
    $this->assertNotSame([], $this->violations($this->service(['field_summary' => str_repeat('a', 301)]), 'field_summary'));
  }

  /**
   * An event has at most one city; a service may have several.
   */
  public function testEventHasOneCity(): void {
    $two_cities = ['field_city' => [$this->createTerm('city', 'tartu')->id(), $this->createTerm('city', 'narva')->id()]];
    $one_city = ['field_city' => [$two_cities['field_city'][0]]];

    $this->assertSame([], $this->violations($this->event($one_city), 'field_city'));
    $this->assertNotSame([], $this->violations($this->event($two_cities), 'field_city'));
    $this->assertSame([], $this->violations($this->service($two_cities), 'field_city'));
  }

  /**
   * Term keys use lowercase letters, digits and underscores only.
   */
  public function testTermKeyFormat(): void {
    $this->assertSame([], $this->violations($this->term('city', 'tartu_2'), 'field_key'));
    foreach (['Tartu', 'tartu city', 'tartu-city', 'jõhvi'] as $bad_key) {
      $this->assertNotSame([], $this->violations($this->term('city', $bad_key), 'field_key'), $bad_key);
    }
  }

  /**
   * A key is unique within its vocabulary, but may repeat across vocabularies.
   */
  public function testTermKeyUniqueWithinVocabulary(): void {
    $online = $this->createTerm('city', 'online');

    $duplicate = $this->violations($this->term('city', 'online'), 'field_key');
    $this->assertCount(1, $duplicate);
    $this->assertStringContainsString('online', $duplicate[0]);
    $this->assertSame([], $this->violations($this->term('service_format', 'online'), 'field_key'));
    // Saving the term with its own key again is fine.
    $this->assertSame([], $this->violations($online, 'field_key'));
  }

  /**
   * Adds a field to bundles of an entity type.
   *
   * @param string $entity_type
   *   The entity type.
   * @param string[] $bundles
   *   The bundles.
   * @param string $name
   *   The field name.
   * @param string $type
   *   The field type.
   * @param int $cardinality
   *   The cardinality.
   * @param array<string, mixed> $settings
   *   The storage settings.
   */
  private function addField(string $entity_type, array $bundles, string $name, string $type, int $cardinality = 1, array $settings = []): void {
    FieldStorageConfig::create([
      'field_name' => $name,
      'entity_type' => $entity_type,
      'type' => $type,
      'cardinality' => $cardinality,
      'settings' => $settings,
    ])->save();
    foreach ($bundles as $bundle) {
      FieldConfig::create([
        'field_name' => $name,
        'entity_type' => $entity_type,
        'bundle' => $bundle,
        'label' => $name,
      ])->save();
    }
  }

  /**
   * Returns an unsaved service.
   *
   * @param array<string, mixed> $values
   *   Field values.
   */
  private function service(array $values): Node {
    return Node::create(['type' => 'service', 'title' => 'Service'] + $values);
  }

  /**
   * Returns an unsaved event.
   *
   * @param array<string, mixed> $values
   *   Field values.
   */
  private function event(array $values): Node {
    return Node::create(['type' => 'event', 'title' => 'Event'] + $values);
  }

  /**
   * Returns an unsaved term with a key.
   */
  private function term(string $vid, string $key): Term {
    return Term::create(['vid' => $vid, 'name' => $key, 'field_key' => $key]);
  }

  /**
   * Creates a term with a key.
   */
  private function createTerm(string $vid, string $key): Term {
    $term = $this->term($vid, $key);
    $term->save();
    return $term;
  }

  /**
   * Returns the violation messages of an entity for one field.
   *
   * @return string[]
   *   The messages.
   */
  private function violations(FieldableEntityInterface $entity, string $field): array {
    $messages = [];
    foreach ($entity->validate()->getByField($field) as $violation) {
      $messages[] = (string) $violation->getMessage();
    }
    return $messages;
  }

}
