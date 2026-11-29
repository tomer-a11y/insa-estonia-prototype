<?php

declare(strict_types=1);

namespace Drupal\insa_core\Controller;

use Drupal\Component\Utility\Xss;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;
use Drupal\Core\Theme\ComponentPluginManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shows every component of theme insa at /insa/components.
 *
 * Each component is rendered twice (docs/SPEC.md, sections 4 and 8, step 7):
 * - with its example values from the component's metadata (English, marked
 *   with lang="en"; view the page at /en/insa/components so that interface
 *   strings are English too), to check that it renders in isolation;
 * - with long Russian text and a 40-character word in every text prop
 *   (lang="ru"), to check that long strings wrap (docs/SPEC.md, section 6).
 */
final class ComponentLibraryController extends ControllerBase {

  /**
   * Russian text that replaces every text example.
   *
   * It is repeated until it is at least LONG_RATIO times as long as the
   * example it replaces, and ends with the 40-character word.
   */
  private const LONG_TEXT = 'Подробная информация об услугах и консультациях для взрослых людей, которые недавно переехали в Эстонию, учат эстонский язык или возвращаются домой';

  /**
   * The long text is at least 47% longer than each example it replaces.
   */
  private const LONG_RATIO = 1.47;

  /**
   * An unbroken word of exactly 40 characters.
   */
  private const LONG_WORD = 'Межгосударственнаяинтеграционнаяпрограмм';

  /**
   * Tags allowed in demo slot content, from the theme's own metadata.
   *
   * The demo content is in thirdPartySettings.insa_core.demo_slots, not in
   * slot examples, because Canvas renders slot examples on the live page
   * whenever a slot is empty (docs/DECISIONS.md, D10.8).
   */
  private const SLOT_TAGS = [
    'a', 'p', 'ul', 'ol', 'li', 'nav', 'div', 'span', 'strong', 'em',
    'form', 'label', 'select', 'option',
  ];

  public function __construct(
    private readonly ComponentPluginManager $componentManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static($container->get('plugin.manager.sdc'));
  }

  /**
   * Builds the component library page.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  public function build(): array {
    $definitions = array_filter(
      $this->componentManager->getDefinitions(),
      static fn (array $definition): bool => ($definition['provider'] ?? '') === 'insa',
    );
    ksort($definitions);

    $build = [
      'intro' => [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $this->t('Every component of theme insa, first with its example values and then with long Russian text and a 40-character word.'),
      ],
    ];
    foreach ($definitions as $id => $definition) {
      $build[$id] = [
        '#type' => 'container',
        '#attributes' => [
          'class' => ['component-library__item'],
          'data-library-component' => $id,
        ],
        'heading' => [
          '#type' => 'html_tag',
          '#tag' => 'h2',
          '#attributes' => ['lang' => 'en'],
          '#value' => $definition['name'] ?? $id,
        ],
        'description' => [
          '#type' => 'html_tag',
          '#tag' => 'p',
          '#attributes' => ['lang' => 'en'],
          '#value' => ($definition['description'] ?? '') . ' (' . $id . ')',
        ],
      ];
      // The page frame is the page itself: every page shows it, and a second
      // main landmark inside this page would be wrong (D10.1).
      if (($definition['thirdPartySettings']['insa_core']['library_preview'] ?? TRUE) === FALSE) {
        $build[$id]['note'] = [
          '#type' => 'html_tag',
          '#tag' => 'p',
          '#attributes' => ['class' => ['component-library__note']],
          '#value' => $this->t('Not rendered here: every page of the site shows this component.'),
        ];
        continue;
      }
      $build[$id] += [
        'example_heading' => [
          '#type' => 'html_tag',
          '#tag' => 'h3',
          '#value' => $this->t('Example values'),
        ],
        'example' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['component-library__example'], 'data-variant' => 'example', 'lang' => 'en'],
          'component' => $this->renderComponent($id, $definition, FALSE),
        ],
        'long_heading' => [
          '#type' => 'html_tag',
          '#tag' => 'h3',
          '#value' => $this->t('Long Russian text and a 40-character word'),
        ],
        'long' => [
          '#type' => 'container',
          '#attributes' => ['class' => ['component-library__example'], 'data-variant' => 'long', 'lang' => 'ru'],
          'component' => $this->renderComponent($id, $definition, TRUE),
        ],
      ];
    }
    return $build;
  }

  /**
   * Builds the render array of one component with example props and slots.
   *
   * @param string $id
   *   The component ID, for example "insa:service-card".
   * @param array<string, mixed> $definition
   *   The component's plugin definition.
   * @param bool $long
   *   Whether to replace text with long Russian text.
   *
   * @return array<string, mixed>
   *   A render array.
   */
  private function renderComponent(string $id, array $definition, bool $long): array {
    $props = [];
    foreach ($definition['props']['properties'] ?? [] as $name => $schema) {
      if (!is_array($schema) || !isset($schema['examples'][0])) {
        continue;
      }
      $value = $long ? $this->lengthen($schema['examples'][0], $schema) : $schema['examples'][0];
      if (($schema['contentMediaType'] ?? NULL) === 'text/html' && is_string($value)) {
        $value = Markup::create(Xss::filterAdmin($value));
      }
      $props[$name] = $value;
    }
    $slots = [];
    $demo_slots = $definition['thirdPartySettings']['insa_core']['demo_slots'] ?? [];
    foreach (array_keys($definition['slots'] ?? []) as $name) {
      $example = is_array($demo_slots) ? (string) ($demo_slots[$name] ?? '') : '';
      if ($long) {
        $example .= '<p>' . self::LONG_TEXT . ' ' . self::LONG_WORD . '</p>';
      }
      $slots[$name] = ['#markup' => Markup::create(Xss::filter($example, self::SLOT_TAGS))];
    }
    return [
      '#type' => 'component',
      '#component' => $id,
      '#props' => $props,
      '#slots' => $slots,
    ];
  }

  /**
   * Replaces the text in an example value with long Russian text.
   *
   * Links, enums, numbers and yes/no values keep their example value.
   *
   * @param mixed $value
   *   The example value.
   * @param array<string, mixed> $schema
   *   The JSON schema of the prop.
   *
   * @return mixed
   *   The lengthened value.
   */
  private function lengthen(mixed $value, array $schema): mixed {
    $types = (array) ($schema['type'] ?? []);
    // At least 47% longer than the example it replaces, with the long word.
    $long = self::LONG_TEXT . ' ' . self::LONG_WORD;
    $target = (int) ceil(self::LONG_RATIO * mb_strlen(is_string($value) ? strip_tags($value) : ''));
    while (mb_strlen($long) < $target) {
      $long = self::LONG_TEXT . ' ' . $long;
    }
    if (in_array('string', $types, TRUE) && !isset($schema['enum']) && !isset($schema['format'])) {
      return ($schema['contentMediaType'] ?? NULL) === 'text/html' ? '<p>' . $long . '</p>' : $long;
    }
    if (in_array('array', $types, TRUE) && is_array($value)) {
      return array_map(static function (mixed $item) use ($long): mixed {
        if (is_array($item) && isset($item['label'])) {
          $item['label'] = $long;
          return $item;
        }
        return is_string($item) ? self::LONG_WORD : $item;
      }, $value);
    }
    return $value;
  }

}
