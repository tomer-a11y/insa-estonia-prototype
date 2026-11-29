<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\Routing\RouteMatch;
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
use Symfony\Component\Routing\Route;

/**
 * Tests the helpers of the Canvas content templates (D10.3, D10.4, D11.1).
 *
 * The next step, event details and service details blocks, and the service
 * breadcrumb.
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class TemplateHelpersTest extends KernelTestBase {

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
    'link',
    'datetime',
    'datetime_range',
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
    $this->installSchema('node', ['node_access']);
    $this->setUpCurrentUser([], ['access content']);
    $this->config('system.date')->set('timezone.default', 'UTC')->save();

    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    NodeType::create(['type' => 'event', 'name' => 'Event'])->save();
    Vocabulary::create(['vid' => 'life_situation', 'name' => 'Life situation'])->save();
    $this->addField('taxonomy_term', 'life_situation', 'field_key', 'string');
    $this->addField('node', 'service', 'field_next_step_label', 'string');
    $this->addField('node', 'service', 'field_next_step_url', 'link');
    $types = ['allowed_values' => ['register' => 'Register', 'apply' => 'Apply']];
    $this->addField('node', 'service', 'field_next_step_type', 'list_string', 1, $types);
    $this->addField('node', 'service', 'field_life_situation', 'entity_reference', -1, ['target_type' => 'taxonomy_term']);
    $this->addField('node', 'service', 'field_details', 'text_long');
    $this->addField('node', 'event', 'field_registration_url', 'link');
    $this->addField('node', 'event', 'field_date', 'daterange', 1, ['datetime_type' => 'datetime']);
    $this->addField('node', 'event', 'field_venue', 'string');
    $languages = ['allowed_values' => ['et' => 'Estonian', 'ru' => 'Russian']];
    $this->addField('node', 'event', 'field_event_language', 'list_string', -1, $languages);
  }

  /**
   * A service's next step: its fields, with external links marked.
   */
  public function testNextStepOfService(): void {
    $service = $this->node('service', [
      'field_next_step_label' => 'Register for the course',
      'field_next_step_url' => ['uri' => 'https://example.com/register'],
      'field_next_step_type' => 'apply',
    ]);
    $this->assertSame([
      'label' => 'Register for the course',
      'url' => 'https://example.com/register',
      'type' => 'apply',
      'is_external' => TRUE,
    ], $this->build('insa_next_step', $service)['#props'] ?? NULL);
  }

  /**
   * An event's next step is its registration link; without one, nothing.
   */
  public function testNextStepOfEvent(): void {
    $event = $this->node('event', ['field_registration_url' => ['uri' => 'https://example.com/event', 'title' => '']]);
    $props = $this->build('insa_next_step', $event)['#props'] ?? [];
    $this->assertSame('Register for the event', $props['label'] ?? NULL);
    $this->assertSame('register', $props['type'] ?? NULL);

    $this->assertArrayNotHasKey('#type', $this->build('insa_next_step', $this->node('event', [])));
  }

  /**
   * Event details: date range as text, venue and language labels.
   */
  public function testEventDetails(): void {
    $event = $this->node('event', [
      'field_date' => ['value' => '2027-03-12T15:00:00', 'end_value' => '2027-03-12T17:00:00'],
      'field_venue' => 'Library, Tartu',
      'field_event_language' => ['et', 'ru'],
    ]);
    $build = $this->build('insa_event_details', $event);
    $this->assertSame('insa:event-card', $build['#component'] ?? NULL);
    $this->assertSame([
      'date_text' => '12.03.2027, 15:00–17:00',
      'venue' => 'Library, Tartu',
      'language_badges' => ['Estonian', 'Russian'],
    ], $build['#props']);

    $two_days = $this->node('event', [
      'field_date' => ['value' => '2027-03-12T15:00:00', 'end_value' => '2027-03-13T11:00:00'],
    ]);
    $this->assertSame('12.03.2027, 15:00–13.03.2027, 11:00', $this->build('insa_event_details', $two_days)['#props']['date_text'] ?? NULL);
  }

  /**
   * A service's details: an accordion, closed, with the text in its slot.
   */
  public function testServiceDetails(): void {
    $service = $this->node('service', [
      'field_details' => ['value' => '<p>Classes meet twice a week.</p>', 'format' => 'plain_text'],
    ]);
    $build = $this->build('insa_service_details', $service);
    $this->assertSame('insa:accordion', $build['#component'] ?? NULL);
    $this->assertSame(['heading' => 'More details', 'open' => FALSE], $build['#props']);
    $this->assertSame('processed_text', $build['#slots']['content']['#type'] ?? NULL);
    $this->assertSame('<p>Classes meet twice a week.</p>', $build['#slots']['content']['#text']);

    // Without details, or with only empty markup, nothing renders.
    foreach ([[], ['field_details' => ['value' => '<p> </p>', 'format' => 'plain_text']]] as $values) {
      $this->assertArrayNotHasKey('#type', $this->build('insa_service_details', $this->node('service', $values)));
    }
  }

  /**
   * A service's breadcrumb: Home › first life situation › the service.
   */
  public function testServiceBreadcrumb(): void {
    $learning = Term::create(['vid' => 'life_situation', 'name' => 'I am learning Estonian', 'field_key' => 'learning']);
    $learning->save();
    $service = $this->node('service', ['title' => 'Estonian course A2', 'field_life_situation' => [$learning->id()]]);
    $route_match = $this->nodeRoute($service);
    $builder = $this->container->get('Drupal\insa_core\Breadcrumb\ServiceBreadcrumbBuilder');

    $this->assertTrue($builder->applies($route_match));
    $this->assertFalse($builder->applies($this->nodeRoute($this->node('event', []))));
    $links = $builder->build($route_match)->getLinks();
    $this->assertCount(3, $links);
    $this->assertSame('<front>', $links[0]->getUrl()->getRouteName());
    $this->assertSame('I am learning Estonian', (string) $links[1]->getText());
    $this->assertSame('view.insa_services.page_1', $links[1]->getUrl()->getRouteName());
    $this->assertSame(['life_situation' => 'learning'], $links[1]->getUrl()->getOption('query'));
    $this->assertSame('Estonian course A2', (string) $links[2]->getText());
    $this->assertSame('<none>', $links[2]->getUrl()->getRouteName());
  }

  /**
   * Adds a field to a bundle.
   *
   * @param string $entity_type
   *   The entity type.
   * @param string $bundle
   *   The bundle.
   * @param string $name
   *   The field name.
   * @param string $type
   *   The field type.
   * @param int $cardinality
   *   The cardinality.
   * @param array<string, mixed> $settings
   *   The storage settings.
   */
  private function addField(string $entity_type, string $bundle, string $name, string $type, int $cardinality = 1, array $settings = []): void {
    FieldStorageConfig::create([
      'field_name' => $name,
      'entity_type' => $entity_type,
      'type' => $type,
      'cardinality' => $cardinality,
      'settings' => $settings,
    ])->save();
    FieldConfig::create([
      'field_name' => $name,
      'entity_type' => $entity_type,
      'bundle' => $bundle,
      'label' => $name,
    ])->save();
  }

  /**
   * Creates a published node.
   *
   * @param string $bundle
   *   The bundle.
   * @param array<string, mixed> $values
   *   Field values.
   */
  private function node(string $bundle, array $values): Node {
    $node = Node::create($values + ['type' => $bundle, 'title' => $bundle, 'status' => 1]);
    $node->save();
    return $node;
  }

  /**
   * Returns the route match of a node's own page.
   */
  private function nodeRoute(Node $node): RouteMatch {
    return new RouteMatch('entity.node.canonical', new Route('/node/{node}'), ['node' => $node], ['node' => (string) $node->id()]);
  }

  /**
   * Builds a block on a node's own page.
   *
   * @return array<string, mixed>
   *   The block's render array.
   */
  private function build(string $plugin_id, Node $node): array {
    $this->container->set('current_route_match', $this->nodeRoute($node));
    return $this->container->get('plugin.manager.block')->createInstance($plugin_id)->build();
  }

}
