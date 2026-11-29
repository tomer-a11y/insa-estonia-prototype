<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\DefaultContent\Exporter;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that news items keep their publication date in exported content.
 *
 * Other content is "created" on import, as core intends (D11.5).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class DefaultContentExportTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'field', 'filter', 'text', 'node', 'insa_core'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['system', 'filter', 'node']);
    $this->installSchema('node', ['node_access']);
    $this->setUpCurrentUser();
    NodeType::create(['type' => 'news', 'name' => 'News'])->save();
    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
  }

  /**
   * News items export their created date; services don't.
   */
  public function testCreatedDate(): void {
    $created = strtotime('2026-11-16 10:00:00 UTC');
    $exporter = $this->container->get(Exporter::class);

    $news = Node::create(['type' => 'news', 'title' => 'News', 'created' => $created]);
    $news->save();
    $this->assertSame($created, (int) ($exporter->export($news)->data['default']['created'][0]['value'] ?? 0));

    $service = Node::create(['type' => 'service', 'title' => 'Service', 'created' => $created]);
    $service->save();
    $this->assertArrayNotHasKey('created', $exporter->export($service)->data['default']);
  }

}
