<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityPublishedInterface;
use Drupal\Core\Language\LanguageInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Says that the page isn't available in the reader's language.
 *
 * On an entity's own page, Drupal shows the source language when the entity
 * has no translation in the interface language, which mixes languages on the
 * page. This block then renders the translation-notice component with a link
 * to the source version (docs/SPEC.md, section 5). Otherwise it renders
 * nothing. It's placed in the Canvas global header region (step 10).
 */
#[Block(
  id: 'insa_translation_notice',
  admin_label: new TranslatableMarkup('Translation notice'),
  category: new TranslatableMarkup('INSA'),
)]
final class TranslationNoticeBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The current route match.
   */
  protected RouteMatchInterface $routeMatch;

  /**
   * The language manager.
   */
  protected LanguageManagerInterface $languageManager;

  /**
   * Constructs the block.
   *
   * @param array<string, mixed> $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   The current route match.
   * @param \Drupal\Core\Language\LanguageManagerInterface $language_manager
   *   The language manager.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, RouteMatchInterface $route_match, LanguageManagerInterface $language_manager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->routeMatch = $route_match;
    $this->languageManager = $language_manager;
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
      $container->get('language_manager'),
    );
  }

  /**
   * {@inheritdoc}
   *
   * @return array<string, mixed>
   *   The translation-notice component, or only cache metadata.
   */
  public function build(): array {
    $build = [];
    $cacheability = new CacheableMetadata();
    $entity = $this->routeEntity();
    if ($entity !== NULL) {
      $cacheability->addCacheableDependency($entity);
      $language = $this->languageManager->getCurrentLanguage(LanguageInterface::TYPE_INTERFACE);
      if (!$this->isAvailableIn($entity, $language->getId())) {
        $source = $entity->getUntranslated();
        $url = $source->toUrl('canonical', ['language' => $source->language()])->toString(TRUE);
        $cacheability->addCacheableDependency($url);
        $build = [
          '#type' => 'component',
          '#component' => 'insa:translation-notice',
          '#props' => [
            // Each language's translation names that language grammatically;
            // the placeholder is for the English source text.
            'message' => (string) $this->t('This page is not available in @language.', ['@language' => $language->getName()]),
            'link_label' => $source->language()->getId() === 'et'
              ? (string) $this->t('Read it in Estonian')
              : (string) $this->t('Read the original version'),
            'link_url' => $url->getGeneratedUrl(),
          ],
        ];
      }
    }
    $cacheability->applyTo($build);
    return $build;
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   The cache contexts: per route (and so per entity) and per language.
   */
  public function getCacheContexts(): array {
    return Cache::mergeContexts(parent::getCacheContexts(), ['route', 'languages:language_interface']);
  }

  /**
   * Returns the translatable entity whose own page this is, if any.
   */
  private function routeEntity(): ?ContentEntityInterface {
    if (!preg_match('/^entity\.([a-z0-9_]+)\.canonical$/', (string) $this->routeMatch->getRouteName(), $matches)) {
      return NULL;
    }
    $entity = $this->routeMatch->getParameter($matches[1]);
    return $entity instanceof ContentEntityInterface && $entity->isTranslatable() ? $entity : NULL;
  }

  /**
   * Whether the entity has a published translation in a language.
   */
  private function isAvailableIn(ContentEntityInterface $entity, string $langcode): bool {
    if (!$entity->hasTranslation($langcode)) {
      return FALSE;
    }
    $translation = $entity->getTranslation($langcode);
    return !$translation instanceof EntityPublishedInterface || $translation->isPublished();
  }

}
