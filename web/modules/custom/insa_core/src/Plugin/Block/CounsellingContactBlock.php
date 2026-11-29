<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Field\EntityReferenceFieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\insa_core\GeneralCounselling;
use Drupal\link\LinkItemInterface;
use Drupal\node\NodeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shows the contact details of the page's counselling point.
 *
 * Canvas maps the heading, email, booking link and opening hours of a
 * referenced counselling point, but not the phone (Canvas excludes telephone
 * fields) or the languages (a list field, whose labels it can't map through a
 * reference). This block renders the whole contact-block component instead
 * (docs/DECISIONS.md, D9.3), for:
 * - a counselling point: its own details;
 * - any node with field_counselling_point (a service): the referenced point;
 * - a page without a node, such as the service list or a Canvas page: the
 *   general counselling point (D11.4).
 */
#[Block(
  id: 'insa_counselling_contact',
  admin_label: new TranslatableMarkup('Counselling contact'),
  category: new TranslatableMarkup('INSA'),
)]
final class CounsellingContactBlock extends NodeRouteBlockBase {

  /**
   * Finds the general counselling point.
   */
  protected GeneralCounselling $generalCounselling;

  /**
   * {@inheritdoc}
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
    $block = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $block->generalCounselling = $container->get(GeneralCounselling::class);
    return $block;
  }

  /**
   * {@inheritdoc}
   *
   * @return array<string, mixed>
   *   The component, or only cache metadata.
   */
  public function build(): array {
    if ($this->routeNode() !== NULL) {
      return parent::build();
    }
    $cacheability = new CacheableMetadata();
    $point = $this->generalCounselling->point($cacheability);
    $build = $point === NULL ? [] : [
      '#type' => 'component',
      '#component' => 'insa:contact-block',
      '#props' => $this->props($point, $cacheability),
    ];
    $cacheability->applyTo($build);
    return $build;
  }

  /**
   * {@inheritdoc}
   */
  protected function buildForNode(NodeInterface $node, CacheableMetadata $cacheability): array {
    $point = $this->counsellingPoint($node, $cacheability);
    if ($point === NULL) {
      return [];
    }
    $cacheability->addCacheableDependency($point);
    return [
      '#type' => 'component',
      '#component' => 'insa:contact-block',
      '#props' => $this->props($point, $cacheability),
    ];
  }

  /**
   * Returns the counselling point for a node, in the current language.
   *
   * @param \Drupal\node\NodeInterface $node
   *   The node of the page.
   * @param \Drupal\Core\Cache\CacheableMetadata $cacheability
   *   Receives the cacheability of the access check.
   */
  private function counsellingPoint(NodeInterface $node, CacheableMetadata $cacheability): ?NodeInterface {
    if ($node->bundle() === 'counselling_point') {
      $point = $node;
    }
    elseif ($node->hasField('field_counselling_point') && ($items = $node->get('field_counselling_point')) instanceof EntityReferenceFieldItemListInterface) {
      $point = $items->referencedEntities()[0] ?? NULL;
    }
    else {
      return NULL;
    }
    if (!$point instanceof NodeInterface) {
      return NULL;
    }
    $access = $point->access('view', NULL, TRUE);
    $cacheability->addCacheableDependency($access);
    if (!$access->isAllowed()) {
      return NULL;
    }
    return $this->entityRepository->getTranslationFromContext($point);
  }

  /**
   * Builds the contact-block props from a counselling point.
   *
   * @param \Drupal\node\NodeInterface $point
   *   The counselling point, in the current language.
   * @param \Drupal\Core\Cache\CacheableMetadata $cacheability
   *   Receives the cacheability of the generated booking URL.
   *
   * @return array<string, mixed>
   *   The props; empty values are left out.
   */
  private function props(NodeInterface $point, CacheableMetadata $cacheability): array {
    $props = ['heading' => (string) $point->label()];
    foreach (['phone' => 'field_phone', 'email' => 'field_email', 'hours' => 'field_hours'] as $prop => $field) {
      if ($point->hasField($field) && !$point->get($field)->isEmpty()) {
        $props[$prop] = (string) $point->get($field)->getString();
      }
    }
    if ($point->hasField('field_booking_url') && !$point->get('field_booking_url')->isEmpty()) {
      $item = $point->get('field_booking_url')->first();
      if ($item instanceof LinkItemInterface) {
        $url = $item->getUrl()->toString(TRUE);
        $cacheability->addCacheableDependency($url);
        $props['booking_url'] = $url->getGeneratedUrl();
      }
    }
    if ($point->hasField('field_service_languages') && !$point->get('field_service_languages')->isEmpty()) {
      $field = $point->get('field_service_languages');
      $options = options_allowed_values($field->getFieldDefinition()->getFieldStorageDefinition(), $point);
      $languages = [];
      foreach ($field as $item) {
        $value = (string) $item->get('value')->getValue();
        $languages[] = (string) ($options[$value] ?? $value);
      }
      $props['languages'] = $languages;
    }
    return $props;
  }

}
