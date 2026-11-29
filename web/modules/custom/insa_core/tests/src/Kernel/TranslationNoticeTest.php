<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\Core\Routing\RouteMatch;
use Drupal\KernelTests\KernelTestBase;
use Drupal\language\Entity\ConfigurableLanguage;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\Routing\Route;

/**
 * Tests the translation notice block (docs/SPEC.md, section 5).
 *
 * The interface language in these tests is English (the default); content is
 * created in Estonian, the site's source language.
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class TranslationNoticeTest extends KernelTestBase {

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
    'language',
    'content_translation',
    'insa_core',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['system', 'filter', 'node', 'language', 'content_translation']);
    $this->installSchema('node', ['node_access']);
    ConfigurableLanguage::createFromLangcode('et')->save();
    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();
    $this->container->get('content_translation.manager')->setEnabled('node', 'service', TRUE);
  }

  /**
   * An untranslated page gets the notice, with a link to the source.
   */
  public function testUntranslatedEntityShowsNotice(): void {
    $node = $this->createService();
    $build = $this->buildFor($this->nodeRoute($node));

    $this->assertSame('component', $build['#type']);
    $this->assertSame('insa:translation-notice', $build['#component']);
    $this->assertSame('This page is not available in English.', $build['#props']['message']);
    $this->assertSame('Read it in Estonian', $build['#props']['link_label']);
    $this->assertStringContainsString('/node/' . $node->id(), $build['#props']['link_url']);
    $this->assertContains('node:' . $node->id(), $build['#cache']['tags']);
  }

  /**
   * A page with a published translation gets no notice.
   */
  public function testTranslatedEntityShowsNothing(): void {
    $node = $this->createService();
    $node->addTranslation('en', ['title' => 'Service', 'status' => 1])->save();
    $build = $this->buildFor($this->nodeRoute($node));

    $this->assertArrayNotHasKey('#type', $build);
    $this->assertContains('node:' . $node->id(), $build['#cache']['tags']);
  }

  /**
   * An unpublished translation counts as missing.
   */
  public function testUnpublishedTranslationShowsNotice(): void {
    $node = $this->createService();
    $node->addTranslation('en', ['title' => 'Service', 'status' => 0])->save();
    $build = $this->buildFor($this->nodeRoute($node));

    $this->assertSame('insa:translation-notice', $build['#component'] ?? NULL);
  }

  /**
   * A page that isn't an entity's own page gets no notice.
   */
  public function testNonEntityRouteShowsNothing(): void {
    $this->createService();
    $build = $this->buildFor(new RouteMatch('user.login', new Route('/user/login')));

    $this->assertArrayNotHasKey('#type', $build);
  }

  /**
   * The block varies by route and by interface language.
   */
  public function testCacheContexts(): void {
    $block = $this->container->get('plugin.manager.block')->createInstance('insa_translation_notice');
    $this->assertContains('route', $block->getCacheContexts());
    $this->assertContains('languages:language_interface', $block->getCacheContexts());
  }

  /**
   * Creates a published service in Estonian.
   */
  private function createService(): Node {
    $node = Node::create(['type' => 'service', 'title' => 'Teenus', 'langcode' => 'et', 'status' => 1]);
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
   * Builds the block for a route.
   *
   * @return array<string, mixed>
   *   The block's render array.
   */
  private function buildFor(RouteMatch $route_match): array {
    $this->container->set('current_route_match', $route_match);
    return $this->container->get('plugin.manager.block')->createInstance('insa_translation_notice')->build();
  }

}
