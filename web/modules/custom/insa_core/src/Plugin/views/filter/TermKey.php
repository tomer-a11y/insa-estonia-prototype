<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\views\filter;

use Drupal\Core\Cache\Cache;
use Drupal\Core\Entity\EntityRepositoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\taxonomy\TermInterface;
use Drupal\views\Attribute\ViewsFilter;
use Drupal\views\Plugin\views\filter\InOperator;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Filters by taxonomy term, using the term's stable key instead of its ID.
 *
 * The options and the URL carry the value of the term's field_key, for
 * example ?life_situation=learning, so links to filtered lists don't depend
 * on term IDs (docs/SPEC.md, sections 3 and 4). At query time the keys are
 * turned into term IDs and matched against the reference field.
 *
 * insa_core's views_data_alter hook offers this filter for every node field
 * that references a vocabulary with field_key.
 */
#[ViewsFilter('insa_term_key')]
final class TermKey extends InOperator {

  /**
   * The entity type manager.
   *
   * Protected and not read-only: Views serialises its handlers, and
   * DependencySerializationTrait restores only such properties.
   */
  protected EntityTypeManagerInterface $entityTypeManager;

  /**
   * The entity repository, for term labels in the current language.
   */
  protected EntityRepositoryInterface $entityRepository;

  /**
   * The options, keyed by field_key, once built.
   *
   * @var array<string, string>|null
   */
  protected ?array $keyedOptions = NULL;

  /**
   * Constructs the filter.
   *
   * @param array<string, mixed> $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   * @param \Drupal\Core\Entity\EntityRepositoryInterface $entity_repository
   *   The entity repository.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, EntityTypeManagerInterface $entity_type_manager, EntityRepositoryInterface $entity_repository) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->entityTypeManager = $entity_type_manager;
    $this->entityRepository = $entity_repository;
  }

  /**
   * Creates the filter with its services.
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
      $container->get('entity_type.manager'),
      $container->get('entity.repository'),
    );
  }

  /**
   * The vocabulary this filter lists, from the Views data definition.
   */
  private function vocabulary(): string {
    return (string) ($this->definition['vocabulary'] ?? '');
  }

  /**
   * {@inheritdoc}
   *
   * @return array<string, string>
   *   Term labels in the current language, keyed by field_key, in term order.
   */
  public function getValueOptions(): array {
    if ($this->keyedOptions === NULL) {
      $this->keyedOptions = [];
      $terms = $this->entityTypeManager->getStorage('taxonomy_term')->loadTree($this->vocabulary(), 0, NULL, TRUE);
      foreach ($terms as $term) {
        if (!$term instanceof TermInterface || !$term->isPublished() || !$term->hasField('field_key') || $term->get('field_key')->isEmpty()) {
          continue;
        }
        $key = (string) $term->get('field_key')->getString();
        $this->keyedOptions[$key] = (string) $this->entityRepository->getTranslationFromContext($term)->label();
      }
    }
    $this->valueOptions = $this->keyedOptions;
    return $this->keyedOptions;
  }

  /**
   * {@inheritdoc}
   */
  public function query(): void {
    $keys = array_filter(array_map('strval', (array) $this->value));
    if ($keys === []) {
      return;
    }
    $tids = $this->entityTypeManager->getStorage('taxonomy_term')->getQuery()
      ->accessCheck(FALSE)
      ->condition('vid', $this->vocabulary())
      ->condition('field_key', $keys, 'IN')
      ->execute();
    // An unknown key matches nothing, rather than being ignored.
    $this->value = $tids === [] ? [0] : array_values(array_map('intval', $tids));
    parent::query();
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   The cache contexts.
   */
  public function getCacheContexts(): array {
    return Cache::mergeContexts(parent::getCacheContexts(), ['languages:language_content']);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   The cache tags.
   */
  public function getCacheTags(): array {
    return Cache::mergeTags(parent::getCacheTags(), ['taxonomy_term_list:' . $this->vocabulary()]);
  }

}
