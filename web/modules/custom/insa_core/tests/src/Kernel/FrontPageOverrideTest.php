<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\path_alias\Entity\PathAlias;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that a front page stored as an alias resolves to its system path.
 *
 * The site stores the home page's Estonian alias, so the setting doesn't
 * depend on the page's ID (D11.10).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class FrontPageOverrideTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'path_alias', 'insa_core'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('path_alias');
    $this->installConfig(['system']);
  }

  /**
   * An alias in the default language becomes its system path.
   */
  public function testAliasResolves(): void {
    $this->createAlias('/page/7', '/avaleht', 'en');
    $this->setFront('/avaleht');
    $this->assertSame('/page/7', $this->front());

    // The stored value stays the alias, as exported to config/sync.
    $this->assertSame('/avaleht', $this->config('system.site')->get('page.front'));

    // A changed alias moves the front page with it.
    $this->createAlias('/page/9', '/avaleht', 'en');
    $this->assertSame('/page/9', $this->front());
  }

  /**
   * System paths, and aliases of other languages only, stay as stored.
   */
  public function testOtherValuesAreKept(): void {
    $this->setFront('/page/3');
    $this->assertSame('/page/3', $this->front());

    $this->createAlias('/page/4', '/glavnaya', 'ru');
    $this->setFront('/glavnaya');
    $this->assertSame('/glavnaya', $this->front());
  }

  /**
   * Creates a path alias.
   */
  private function createAlias(string $path, string $alias, string $langcode): void {
    PathAlias::create(['path' => $path, 'alias' => $alias, 'langcode' => $langcode])->save();
  }

  /**
   * Stores the front page setting.
   */
  private function setFront(string $front): void {
    $this->config('system.site')->set('page.front', $front)->save();
  }

  /**
   * Returns the front page as the site sees it, with overrides.
   */
  private function front(): mixed {
    $this->container->get('config.factory')->reset('system.site');
    return $this->container->get('config.factory')->get('system.site')->get('page.front');
  }

}
