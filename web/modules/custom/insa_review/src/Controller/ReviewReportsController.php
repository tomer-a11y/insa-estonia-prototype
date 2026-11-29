<?php

declare(strict_types=1);

namespace Drupal\insa_review\Controller;

use Drupal\Component\Serialization\Yaml;
use Drupal\Component\Utility\Html;
use Drupal\Core\Config\StorageInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Entity\EntityTypeBundleInfoInterface;
use Drupal\Core\Extension\ModuleExtensionList;
use Drupal\Core\Extension\ThemeExtensionList;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\Field\FieldTypePluginManagerInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\field\FieldConfigInterface;
use Drupal\user\PermissionHandlerInterface;
use Drupal\user\RoleInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Read-only reports for evaluators (docs/SPEC.md, section 5; Annex 7, 5.3).
 *
 * Core's pages for content types, modules and permissions need permissions
 * that also allow changing them. These reports show the same information and
 * only read it: entity and field definitions, the extension lists, role
 * configuration and the active configuration storage. Nothing here writes.
 */
final class ReviewReportsController extends ControllerBase {

  /**
   * Entity types whose bundles and fields the content model report shows.
   */
  private const CONTENT_ENTITY_TYPES = ['node', 'taxonomy_term', 'media'];

  public function __construct(
    private readonly EntityTypeBundleInfoInterface $bundleInfo,
    private readonly EntityFieldManagerInterface $fieldManager,
    private readonly FieldTypePluginManagerInterface $fieldTypes,
    private readonly ModuleExtensionList $moduleList,
    private readonly ThemeExtensionList $themeList,
    private readonly PermissionHandlerInterface $permissions,
    private readonly StorageInterface $configStorage,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('entity_type.bundle.info'),
      $container->get('entity_field.manager'),
      $container->get('plugin.manager.field.field_type'),
      $container->get('extension.list.module'),
      $container->get('extension.list.theme'),
      $container->get('user.permissions'),
      $container->get('config.storage'),
    );
  }

  /**
   * Lists the reports.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function index(): array {
    $reports = [
      'insa_review.content_model' => [
        $this->t('Content types and fields'),
        $this->t('Every content type, vocabulary and media type, with its fields.'),
      ],
      'insa_review.modules' => [
        $this->t('Modules and themes'),
        $this->t('Every installed module and theme, with its version and origin.'),
      ],
      'insa_review.roles' => [
        $this->t('Roles and permissions'),
        $this->t('Every role and the permissions it has.'),
      ],
      'insa_review.config' => [
        $this->t('Configuration'),
        $this->t('Every item of the active configuration, shown as YAML.'),
      ],
    ];
    $rows = [];
    foreach ($reports as $route => [$title, $description]) {
      $rows[] = [Link::createFromRoute($title, $route), $description];
    }
    return [
      'intro' => ['#markup' => '<p>' . $this->t('These reports only show information; they change nothing.') . '</p>'],
      'reports' => [
        '#type' => 'table',
        '#header' => [$this->t('Report'), $this->t('What it shows')],
        '#rows' => $rows,
      ],
    ];
  }

  /**
   * Shows the content types, vocabularies and media types with their fields.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function contentModel(): array {
    $build = [];
    foreach (self::CONTENT_ENTITY_TYPES as $entity_type_id) {
      if (!$this->entityTypeManager()->hasDefinition($entity_type_id)) {
        continue;
      }
      $entity_type = $this->entityTypeManager()->getDefinition($entity_type_id);
      // The plural label of the bundle type: "Content types", "Vocabularies".
      $bundle_type = $entity_type->getBundleEntityType();
      $heading = $bundle_type !== NULL ? $this->entityTypeManager()->getDefinition($bundle_type)->getCollectionLabel() : $entity_type->getLabel();
      $build[$entity_type_id] = [
        '#type' => 'html_tag',
        '#tag' => 'h2',
        '#value' => $heading,
      ];
      $label_key = $entity_type->getKey('label');
      foreach ($this->bundleInfo->getBundleInfo($entity_type_id) as $bundle => $info) {
        $rows = [];
        foreach ($this->fieldManager->getFieldDefinitions($entity_type_id, $bundle) as $name => $field) {
          if ($name === $label_key || $field instanceof FieldConfigInterface) {
            $rows[] = $this->fieldRow($name, $field);
          }
        }
        $build["$entity_type_id:$bundle"] = [
          '#type' => 'table',
          '#caption' => $this->t('@label (@machine_name)', ['@label' => $info['label'], '@machine_name' => $bundle]),
          '#header' => [
            $this->t('Field'),
            $this->t('Machine name'),
            $this->t('Type'),
            $this->t('Required'),
            $this->t('Translatable'),
            $this->t('Values'),
          ],
          '#rows' => $rows,
          '#attributes' => ['data-bundle' => "$entity_type_id.$bundle"],
        ];
      }
    }
    return $build;
  }

  /**
   * Builds the table row of one field.
   *
   * @return array<int, mixed>
   *   The cells.
   */
  private function fieldRow(string $name, FieldDefinitionInterface $field): array {
    $type = $this->fieldTypes->getDefinition($field->getType(), FALSE);
    $cardinality = $field->getFieldStorageDefinition()->getCardinality();
    return [
      $field->getLabel(),
      $name,
      $type['label'] ?? $field->getType(),
      $field->isRequired() ? $this->t('Yes') : $this->t('No'),
      $field->isTranslatable() ? $this->t('Yes') : $this->t('No'),
      $cardinality === FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED ? $this->t('Unlimited') : (string) $cardinality,
    ];
  }

  /**
   * Shows the installed modules and themes.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function modules(): array {
    $header = [
      $this->t('Name'),
      $this->t('Machine name'),
      $this->t('Version'),
      $this->t('Origin'),
      $this->t('Description'),
    ];
    $build = [];
    foreach (['modules' => $this->moduleList, 'themes' => $this->themeList] as $key => $list) {
      $rows = [];
      foreach ($list->getAllInstalledInfo() as $machine_name => $info) {
        $path = $list->getPath($machine_name);
        $rows[$machine_name] = [
          'data' => [
            $info['name'] ?? $machine_name,
            $machine_name,
            $info['version'] ?? '',
            match (TRUE) {
              str_starts_with($path, 'core/') => $this->t('Drupal core'),
              str_contains($path, '/custom/') => $this->t('Custom, made for this site'),
              default => $this->t('Contributed'),
            },
            $info['description'] ?? '',
          ],
          'data-extension' => $machine_name,
        ];
      }
      ksort($rows);
      $build[$key] = [
        '#type' => 'table',
        '#caption' => $key === 'modules' ? $this->t('Modules (@count)', ['@count' => count($rows)]) : $this->t('Themes (@count)', ['@count' => count($rows)]),
        '#header' => $header,
        '#rows' => array_values($rows),
      ];
    }
    return $build;
  }

  /**
   * Shows every role with its permissions.
   *
   * Each permission row carries data attributes for automated checks: the
   * permission's machine name and whether Drupal marks it restricted.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function roles(): array {
    $definitions = $this->permissions->getPermissions();
    $modules = $this->moduleList->getAllInstalledInfo();
    $roles = $this->entityTypeManager()->getStorage('user_role')->loadMultiple();
    uasort($roles, static fn (RoleInterface $a, RoleInterface $b): int => $a->getWeight() <=> $b->getWeight());

    $build = [];
    foreach ($roles as $role_id => $role) {
      $rows = [];
      if ($role->isAdmin()) {
        $rows[] = [['data' => $this->t('All permissions: this is the administrator role.'), 'colspan' => 4]];
      }
      $permissions = $role->getPermissions();
      sort($permissions);
      foreach ($permissions as $permission) {
        $definition = $definitions[$permission] ?? [];
        $restricted = !empty($definition['restrict access']);
        $provider = $definition['provider'] ?? '';
        $rows[] = [
          'data' => [
            $definition['title'] ?? $permission,
            $permission,
            $modules[$provider]['name'] ?? $provider,
            $restricted ? $this->t('Restricted') : '',
          ],
          'data-permission' => $permission,
          'data-restricted' => $restricted ? 'true' : 'false',
        ];
      }
      $build[$role_id] = [
        '#type' => 'table',
        '#caption' => $this->t('@label (@machine_name)', ['@label' => $role->label(), '@machine_name' => $role_id]),
        '#header' => [$this->t('Permission'), $this->t('Machine name'), $this->t('Module'), $this->t('Restricted')],
        '#rows' => $rows,
        '#empty' => $this->t('No permissions.'),
        '#attributes' => ['data-role' => $role_id],
      ];
    }
    return $build;
  }

  /**
   * Lists the items of the active configuration, grouped by their owner.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function configList(): array {
    $groups = [];
    foreach ($this->configStorage->listAll() as $name) {
      $groups[strstr($name, '.', TRUE) ?: $name][] = Link::createFromRoute($name, 'insa_review.config_item', ['name' => $name]);
    }
    ksort($groups);
    $build = [
      'intro' => ['#markup' => '<p>' . $this->t('The active configuration, as the site uses it now. Translations are shown with each item.') . '</p>'],
    ];
    foreach ($groups as $owner => $links) {
      $build[$owner] = [
        '#theme' => 'item_list',
        '#title' => $owner,
        '#items' => $links,
      ];
    }
    return $build;
  }

  /**
   * Shows one configuration item as YAML, with its translations.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function configItem(string $name): array {
    $data = $this->configStorage->read($name);
    if ($data === FALSE) {
      throw new NotFoundHttpException();
    }
    $build = [
      'back' => ['#markup' => '<p>' . Link::fromTextAndUrl($this->t('All configuration'), Url::fromRoute('insa_review.config'))->toString() . '</p>'],
      'data' => $this->yaml($data),
    ];
    foreach ($this->configStorage->getAllCollectionNames() as $collection) {
      $translation = $this->configStorage->createCollection($collection)->read($name);
      if ($translation !== FALSE) {
        $build[$collection] = [
          'heading' => ['#type' => 'html_tag', '#tag' => 'h2', '#value' => $collection],
          'data' => $this->yaml($translation),
        ];
      }
    }
    return $build;
  }

  /**
   * Returns the title of a configuration item's page.
   */
  public function configItemTitle(string $name): string {
    return $name;
  }

  /**
   * Renders configuration data as YAML in a code block.
   *
   * @param array<string, mixed> $data
   *   The configuration data.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  private function yaml(array $data): array {
    return [
      '#markup' => '<pre class="insa-review-yaml"><code>' . Html::escape(Yaml::encode($data)) . '</code></pre>',
    ];
  }

}
