<?php

declare(strict_types=1);

namespace Drupal\insa_core\Config;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryOverrideInterface;
use Drupal\Core\Config\StorageInterface;
use Drupal\path_alias\AliasRepositoryInterface;

/**
 * Lets the front page be set by a path alias of the site's default language.
 *
 * The home page is a Canvas page, which is content: its ID depends on the
 * order of the install, but its aliases come from the site recipe and stay
 * the same (/avaleht, /home, /glavnaya). The stored setting is therefore the
 * Estonian alias. Drupal looks an alias up in the language of the request
 * only, so /en would not find /avaleht; and Canvas recognises its home page
 * only by the page's own path. This override turns a stored alias into the
 * system path it points to, in every language. Any other value, such as a
 * page Canvas sets as the home page, is left as it is (docs/DECISIONS.md,
 * D11.10).
 */
final class FrontPageOverride implements ConfigFactoryOverrideInterface {

  public function __construct(
    private readonly StorageInterface $storage,
    private readonly ?AliasRepositoryInterface $aliasRepository = NULL,
  ) {}

  /**
   * {@inheritdoc}
   *
   * @param string[] $names
   *   The names of the configuration objects being loaded.
   *
   * @return array<string, array<string, mixed>>
   *   The front page as a system path, if it was stored as an alias.
   */
  public function loadOverrides($names): array {
    if ($this->aliasRepository === NULL || !in_array('system.site', $names, TRUE)) {
      return [];
    }
    // The stored values, read directly: the configuration factory is what is
    // asking for this override.
    $site = $this->storage->read('system.site');
    $front = $site['page']['front'] ?? NULL;
    $langcode = $site['default_langcode'] ?? NULL;
    if (!is_string($front) || $front === '' || !is_string($langcode)) {
      return [];
    }
    $alias = $this->aliasRepository->lookupByAlias($front, $langcode);
    if ($alias === NULL || $alias['path'] === $front) {
      return [];
    }
    return ['system.site' => ['page' => ['front' => $alias['path']]]];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheSuffix(): string {
    return 'insa_front_page';
  }

  /**
   * {@inheritdoc}
   */
  public function createConfigObject($name, $collection = StorageInterface::DEFAULT_COLLECTION) {
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheableMetadata($name): CacheableMetadata {
    $metadata = new CacheableMetadata();
    if ($name === 'system.site') {
      // A changed alias changes the front page.
      $metadata->addCacheTags(['path_alias_list']);
    }
    return $metadata;
  }

}
