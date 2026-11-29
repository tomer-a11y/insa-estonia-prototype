<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\Routing\RouteMatch;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\Routing\Route;

/**
 * Tests the counselling contact block, the field-mapping helper (D9.3).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class CounsellingContactBlockTest extends KernelTestBase {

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
    'telephone',
    'insa_core',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['system', 'filter', 'node', 'insa_core']);
    $this->installSchema('node', ['node_access']);
    $this->setUpCurrentUser([], ['access content']);

    NodeType::create(['type' => 'counselling_point', 'name' => 'Counselling point'])->save();
    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    $fields = [
      ['counselling_point', 'field_phone', 'telephone', 1, []],
      ['counselling_point', 'field_email', 'email', 1, []],
      ['counselling_point', 'field_booking_url', 'link', 1, []],
      ['counselling_point', 'field_hours', 'string_long', 1, []],
      [
        'counselling_point',
        'field_service_languages',
        'list_string',
        -1,
        ['allowed_values' => ['et' => 'Estonian', 'ru' => 'Russian']],
      ],
      ['service', 'field_counselling_point', 'entity_reference', 1, ['target_type' => 'node']],
    ];
    foreach ($fields as [$bundle, $name, $type, $cardinality, $settings]) {
      FieldStorageConfig::create([
        'field_name' => $name,
        'entity_type' => 'node',
        'type' => $type,
        'cardinality' => $cardinality,
        'settings' => $settings,
      ])->save();
      FieldConfig::create([
        'field_name' => $name,
        'entity_type' => 'node',
        'bundle' => $bundle,
        'label' => $name,
      ])->save();
    }
  }

  /**
   * A service page shows its counselling point, including phone and languages.
   */
  public function testServiceShowsReferencedPoint(): void {
    $point = $this->createPoint();
    $service = $this->createService((int) $point->id());
    $build = $this->buildFor($service);

    $this->assertSame('insa:contact-block', $build['#component'] ?? NULL);
    $this->assertSame([
      'heading' => 'Language counselling',
      'phone' => '+372 600 0000',
      'email' => 'info@example.com',
      'hours' => "Mon–Fri 9–17\nSat 10–14",
      'booking_url' => 'https://example.com/book',
      'languages' => ['Estonian', 'Russian'],
    ], $build['#props']);
    $this->assertContains('node:' . $point->id(), $build['#cache']['tags']);
    $this->assertContains('node:' . $service->id(), $build['#cache']['tags']);
  }

  /**
   * A counselling point's own page shows its own details.
   */
  public function testCounsellingPointShowsItself(): void {
    $point = $this->createPoint();
    $build = $this->buildFor($point);

    $this->assertSame('Language counselling', $build['#props']['heading'] ?? NULL);
  }

  /**
   * An unpublished counselling point isn't shown to someone who can't see it.
   */
  public function testUnpublishedPointIsHidden(): void {
    $point = $this->createPoint(0);
    $service = $this->createService((int) $point->id());

    $this->assertArrayNotHasKey('#type', $this->buildFor($service));
  }

  /**
   * Pages without a node show the general counselling point, if it is set.
   */
  public function testNonNodeRouteShowsGeneralPoint(): void {
    $this->container->set('current_route_match', new RouteMatch('view.insa_services.page_1', new Route('/teenused')));
    $build = fn (): array => $this->container->get('plugin.manager.block')->createInstance('insa_counselling_contact')->build();

    // Not set yet: nothing, but the setting is a cache dependency.
    $this->assertArrayNotHasKey('#type', $build());
    $this->assertContains('config:insa_core.settings', $build()['#cache']['tags'] ?? []);

    $general = $this->createPoint();
    $this->config('insa_core.settings')->set('general_counselling_point', $general->uuid())->save();
    $this->assertSame($general->label(), $build()['#props']['heading'] ?? NULL);

    // An unpublished general point is hidden from readers.
    $general->setUnpublished()->save();
    // Access results are cached for the request; a new request starts empty.
    $this->container->get('entity_type.manager')->getAccessControlHandler('node')->resetCache();
    $this->assertArrayNotHasKey('#type', $build());
  }

  /**
   * Creates a published service that refers to a counselling point.
   */
  private function createService(int $point_id): Node {
    $service = Node::create([
      'type' => 'service',
      'title' => 'Course',
      'status' => 1,
      'field_counselling_point' => $point_id,
    ]);
    $service->save();
    return $service;
  }

  /**
   * Creates a counselling point with every contact detail.
   */
  private function createPoint(int $status = 1): Node {
    $point = Node::create([
      'type' => 'counselling_point',
      'title' => 'Language counselling',
      'status' => $status,
      'field_phone' => '+372 600 0000',
      'field_email' => 'info@example.com',
      'field_booking_url' => ['uri' => 'https://example.com/book'],
      'field_hours' => "Mon–Fri 9–17\nSat 10–14",
      'field_service_languages' => ['et', 'ru'],
    ]);
    $point->save();
    return $point;
  }

  /**
   * Builds the block on a node's own page.
   *
   * @return array<string, mixed>
   *   The block's render array.
   */
  private function buildFor(Node $node): array {
    $route_match = new RouteMatch(
      'entity.node.canonical',
      new Route('/node/{node}'),
      ['node' => $node],
      ['node' => (string) $node->id()],
    );
    $this->container->set('current_route_match', $route_match);
    return $this->container->get('plugin.manager.block')->createInstance('insa_counselling_contact')->build();
  }

}
