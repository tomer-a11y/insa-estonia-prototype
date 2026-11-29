<?php

declare(strict_types=1);

namespace Drupal\insa_core;

use Drupal\Core\Cache\RefinableCacheableDependencyInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityRepositoryInterface;
use Drupal\node\NodeInterface;

/**
 * Finds the general counselling point: where readers turn for help.
 *
 * The point is sample content, so the setting stores its UUID, which stays
 * the same on every install (insa_core.settings:general_counselling_point).
 * Pages without a counselling point of their own use it: the service list
 * and its empty state (docs/DECISIONS.md, D11.4).
 */
final class GeneralCounselling {

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly EntityRepositoryInterface $entityRepository,
  ) {}

  /**
   * Returns the general counselling point in the current language, if any.
   *
   * @param \Drupal\Core\Cache\RefinableCacheableDependencyInterface $cacheability
   *   Receives the setting, the node and the access result.
   */
  public function point(RefinableCacheableDependencyInterface $cacheability): ?NodeInterface {
    $config = $this->configFactory->get('insa_core.settings');
    $cacheability->addCacheableDependency($config);
    $uuid = $config->get('general_counselling_point');
    if (!is_string($uuid) || $uuid === '') {
      return NULL;
    }
    $node = $this->entityRepository->loadEntityByUuid('node', $uuid);
    if (!$node instanceof NodeInterface) {
      // It may be created later, for example by the site recipe.
      $cacheability->addCacheTags(['node_list']);
      return NULL;
    }
    $cacheability->addCacheableDependency($node);
    $access = $node->access('view', NULL, TRUE);
    $cacheability->addCacheableDependency($access);
    if (!$access->isAllowed()) {
      return NULL;
    }
    return $this->entityRepository->getTranslationFromContext($node);
  }

}
