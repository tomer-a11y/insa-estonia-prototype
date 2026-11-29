<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Entity\EntityRepositoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\node\NodeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Base for blocks that render a component from the node of the current page.
 *
 * These blocks are the field-mapping helpers Canvas content templates need
 * where Canvas can't map a prop to a field (docs/DECISIONS.md, D9.3, D10.3).
 * They find the node through the route instead of a block context, because
 * Canvas block components can't have required contexts; any node parameter
 * counts, so they also work where Canvas previews a template.
 */
abstract class NodeRouteBlockBase extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The current route match.
   */
  protected RouteMatchInterface $routeMatch;

  /**
   * The entity repository, for the current language's translation.
   */
  protected EntityRepositoryInterface $entityRepository;

  /**
   * Constructs the block.
   *
   * Final, so that create() can use new static(); subclasses add services in
   * create() instead.
   *
   * @param array<string, mixed> $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   The current route match.
   * @param \Drupal\Core\Entity\EntityRepositoryInterface $entity_repository
   *   The entity repository.
   */
  final public function __construct(array $configuration, $plugin_id, $plugin_definition, RouteMatchInterface $route_match, EntityRepositoryInterface $entity_repository) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->routeMatch = $route_match;
    $this->entityRepository = $entity_repository;
  }

  /**
   * Creates the block with its services.
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   *   The service container.
   * @param array<string, mixed> $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('current_route_match'),
      $container->get('entity.repository'),
    );
  }

  /**
   * {@inheritdoc}
   *
   * @return array<string, mixed>
   *   The component, or only cache metadata.
   */
  public function build(): array {
    $cacheability = new CacheableMetadata();
    $build = [];
    $node = $this->routeNode();
    if ($node !== NULL) {
      $cacheability->addCacheableDependency($node);
      $build = $this->buildForNode($this->entityRepository->getTranslationFromContext($node), $cacheability);
    }
    $cacheability->applyTo($build);
    return $build;
  }

  /**
   * Builds the component for the page's node, in the current language.
   *
   * @param \Drupal\node\NodeInterface $node
   *   The node of the page.
   * @param \Drupal\Core\Cache\CacheableMetadata $cacheability
   *   Receives everything the output depends on.
   *
   * @return array<string, mixed>
   *   A render array, or an empty array to render nothing.
   */
  abstract protected function buildForNode(NodeInterface $node, CacheableMetadata $cacheability): array;

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   The cache contexts: per route (and so per node) and per language.
   */
  public function getCacheContexts(): array {
    return Cache::mergeContexts(parent::getCacheContexts(), ['route', 'languages:language_content']);
  }

  /**
   * Returns the node of the current route, if any.
   */
  protected function routeNode(): ?NodeInterface {
    foreach ($this->routeMatch->getParameters()->all() as $parameter) {
      if ($parameter instanceof NodeInterface) {
        return $parameter;
      }
    }
    return NULL;
  }

}
