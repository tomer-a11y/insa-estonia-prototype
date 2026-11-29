<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Kernel;

use Drupal\content_moderation\Plugin\WorkflowType\ContentModerationInterface;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\node\NodeInterface;
use Drupal\Tests\content_moderation\Traits\ContentModerationTestTrait;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that published content can be imported under the editorial workflow.
 *
 * Draft can't move to Published directly, so only new entities that are
 * being synced may arrive in another state (D11.3).
 */
#[Group('insa_core')]
#[RunTestsInSeparateProcesses]
final class ModerationImportTest extends KernelTestBase {

  use ContentModerationTestTrait;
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
    'workflows',
    'content_moderation',
    'insa_core',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('content_moderation_state');
    $this->installConfig(['system', 'filter', 'node', 'content_moderation']);
    $this->installSchema('node', ['node_access']);
    NodeType::create(['type' => 'service', 'name' => 'Service'])->save();

    // As in the site's workflow: publishing needs a review first.
    $workflow = $this->createEditorialWorkflow();
    $type = $workflow->getTypePlugin();
    $this->assertInstanceOf(ContentModerationInterface::class, $type);
    $type->addState('needs_review', 'Needs review');
    $type->addTransition('submit_for_review', 'Submit for review', ['draft'], 'needs_review');
    $type->setTransitionFromStates('publish', ['needs_review', 'published']);
    $type->addEntityTypeAndBundle('node', 'service');
    $workflow->save();

    // The importer validates as an administrator.
    $this->setUpCurrentUser([], [], TRUE);
  }

  /**
   * A new published entity is valid only while it is being synced.
   */
  public function testNewPublishedEntity(): void {
    $edited = $this->service('published');
    $this->assertSame(['moderation_state'], $this->violatedProperties($edited), 'Draft to Published is refused in the editor.');

    $imported = $this->service('published')->setSyncing(TRUE);
    $this->assertSame([], $this->violatedProperties($imported));
    $imported->save();
    $this->assertTrue(Node::load($imported->id())?->isPublished());
  }

  /**
   * Synced entities still need a state that exists in the workflow.
   */
  public function testUnknownStateIsRefused(): void {
    $imported = $this->service('no_such_state')->setSyncing(TRUE);
    $this->assertSame(['moderation_state'], $this->violatedProperties($imported));
  }

  /**
   * Existing entities get core's full validation, also when syncing.
   */
  public function testExistingEntityKeepsTransitionRules(): void {
    $node = $this->service('draft');
    $node->save();
    $node->set('moderation_state', 'published')->setSyncing(TRUE);
    $this->assertSame(['moderation_state'], $this->violatedProperties($node));
  }

  /**
   * Creates an unsaved service in a moderation state.
   */
  private function service(string $state): NodeInterface {
    return Node::create(['type' => 'service', 'title' => 'Service', 'moderation_state' => $state]);
  }

  /**
   * Returns the property paths of an entity's violations.
   *
   * @return string[]
   *   The paths, without duplicates.
   */
  private function violatedProperties(NodeInterface $node): array {
    $paths = [];
    foreach ($node->validate() as $violation) {
      $paths[] = explode('.', $violation->getPropertyPath())[0];
    }
    return array_values(array_unique($paths));
  }

}
