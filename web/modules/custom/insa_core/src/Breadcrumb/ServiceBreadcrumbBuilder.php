<?php

declare(strict_types=1);

namespace Drupal\insa_core\Breadcrumb;

use Drupal\Core\Breadcrumb\Breadcrumb;
use Drupal\Core\Breadcrumb\BreadcrumbBuilderInterface;
use Drupal\Core\Entity\EntityRepositoryInterface;
use Drupal\Core\Field\EntityReferenceFieldItemListInterface;
use Drupal\Core\Link;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Drupal\node\NodeInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Builds the breadcrumb of service pages: Home › life situation › service.
 *
 * The life situation is the service's first one and links to the service
 * list filtered by its key (docs/SPEC.md, section 2). The last item is the
 * service itself, without a link.
 */
final class ServiceBreadcrumbBuilder implements BreadcrumbBuilderInterface {

  use StringTranslationTrait;

  public function __construct(
    protected EntityRepositoryInterface $entityRepository,
  ) {}

  /**
   * {@inheritdoc}
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   The route match.
   * @param \Drupal\Core\Cache\CacheableMetadata|null $cacheable_metadata
   *   Receives the route as a cache dependency.
   */
  public function applies(RouteMatchInterface $route_match, $cacheable_metadata = NULL): bool {
    $cacheable_metadata?->addCacheContexts(['route']);
    $node = $route_match->getParameter('node');
    return $route_match->getRouteName() === 'entity.node.canonical'
      && $node instanceof NodeInterface
      && $node->bundle() === 'service';
  }

  /**
   * {@inheritdoc}
   */
  public function build(RouteMatchInterface $route_match): Breadcrumb {
    $breadcrumb = new Breadcrumb();
    $breadcrumb->addCacheContexts(['route', 'languages:language_content']);
    $node = $route_match->getParameter('node');
    if (!$node instanceof NodeInterface) {
      return $breadcrumb;
    }
    $node = $this->entityRepository->getTranslationFromContext($node);
    $breadcrumb->addCacheableDependency($node);

    $links = [Link::createFromRoute($this->t('Home'), '<front>')];
    $situation = $this->firstLifeSituation($node);
    if ($situation !== NULL) {
      $breadcrumb->addCacheableDependency($situation);
      $links[] = Link::fromTextAndUrl(
        (string) $situation->label(),
        Url::fromRoute('view.insa_services.page_1', [], ['query' => ['life_situation' => $situation->get('field_key')->getString()]]),
      );
    }
    $links[] = Link::fromTextAndUrl((string) $node->label(), Url::fromRoute('<none>'));
    return $breadcrumb->setLinks($links);
  }

  /**
   * Returns the service's first life situation, in the current language.
   */
  private function firstLifeSituation(NodeInterface $node): ?TermInterface {
    if (!$node->hasField('field_life_situation')) {
      return NULL;
    }
    $items = $node->get('field_life_situation');
    $term = $items instanceof EntityReferenceFieldItemListInterface ? ($items->referencedEntities()[0] ?? NULL) : NULL;
    if (!$term instanceof TermInterface) {
      return NULL;
    }
    return $this->entityRepository->getTranslationFromContext($term);
  }

}
