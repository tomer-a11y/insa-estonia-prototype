<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_review\Kernel;

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\insa_review\Controller\ReviewReportsController;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use Drupal\user\Entity\Role;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Tests the read-only review reports (docs/SPEC.md, section 5; D12.3).
 */
#[Group('insa_review')]
#[RunTestsInSeparateProcesses]
final class ReviewReportsTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * The routes of the reports.
   */
  private const ROUTES = [
    'insa_review.index' => [],
    'insa_review.content_model' => [],
    'insa_review.modules' => [],
    'insa_review.roles' => [],
    'insa_review.config' => [],
    'insa_review.config_item' => ['name' => 'system.site'],
  ];

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'field', 'filter', 'text', 'node', 'insa_review'];

  /**
   * The controller under test.
   */
  private ReviewReportsController $controller;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['system', 'filter', 'node']);
    // User 1 bypasses every access check; take that ID first.
    $this->createUser([], 'site_admin');

    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    FieldStorageConfig::create(['field_name' => 'field_cost', 'entity_type' => 'node', 'type' => 'string'])->save();
    FieldConfig::create([
      'field_name' => 'field_cost',
      'entity_type' => 'node',
      'bundle' => 'service',
      'label' => 'Cost',
      'required' => TRUE,
    ])->save();
    Role::create(['id' => 'reviewer', 'label' => 'Reviewer'])
      ->grantPermission('view insa review reports')
      ->grantPermission('administer users')
      ->save();

    $this->controller = ReviewReportsController::create($this->container);
  }

  /**
   * Only the review permission opens the reports.
   */
  public function testAccess(): void {
    $access = $this->container->get('access_manager');
    $without = $this->createUser(['access content']);
    $with = $this->createUser(['view insa review reports']);
    foreach (self::ROUTES as $route => $parameters) {
      $this->assertFalse($access->checkNamedRoute($route, $parameters, $without), "$route without the permission");
      $this->assertTrue($access->checkNamedRoute($route, $parameters, $with), "$route with the permission");
    }
  }

  /**
   * The content model lists the bundles with their fields.
   */
  public function testContentModel(): void {
    $html = $this->html($this->controller->contentModel());
    $this->assertStringContainsString('data-bundle="node.service"', $html);
    $this->assertStringContainsString('field_cost', $html);
    $this->assertStringContainsString('<td>title</td>', $html);
  }

  /**
   * The modules report shows where each module comes from.
   */
  public function testModules(): void {
    $html = $this->html($this->controller->modules());
    $this->assertMatchesRegularExpression('/data-extension="insa_review".*Custom, made for this site/s', $html);
    $this->assertMatchesRegularExpression('/data-extension="node".*Drupal core/s', $html);
  }

  /**
   * The roles report marks restricted permissions.
   */
  public function testRoles(): void {
    $html = $this->html($this->controller->roles());
    $this->assertStringContainsString('data-role="reviewer"', $html);
    $this->assertStringContainsString('data-permission="administer users" data-restricted="true"', $html);
    $this->assertStringContainsString('data-permission="view insa review reports" data-restricted="false"', $html);
  }

  /**
   * The configuration report shows items as YAML, and only existing ones.
   */
  public function testConfiguration(): void {
    $this->assertStringContainsString('system.site', $this->html($this->controller->configList()));
    $before = $this->container->get('config.storage')->read('system.site');
    $this->assertStringContainsString('page:', $this->html($this->controller->configItem('system.site')));
    $this->assertSame($before, $this->container->get('config.storage')->read('system.site'), 'Reading changes nothing.');

    $this->expectException(NotFoundHttpException::class);
    $this->controller->configItem('insa_review.no_such_item');
  }

  /**
   * Renders a render array to HTML.
   *
   * @param array<string, mixed> $build
   *   The render array.
   */
  private function html(array $build): string {
    return (string) $this->container->get('renderer')->renderInIsolation($build);
  }

}
