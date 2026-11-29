<?php

declare(strict_types=1);

namespace Drupal\Tests\insa_core\Unit;

use Drupal\Component\Serialization\Yaml;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Every text format in the site's configuration filters HTML (D2.11).
 *
 * The site never gets an unfiltered format such as Full HTML: each format
 * must restrict HTML (filter_html) or escape it (filter_html_escape). Reads
 * the exported configuration, which is what every install uses.
 */
#[Group('insa_core')]
final class TextFormatsTest extends UnitTestCase {

  /**
   * Every exported text format has an enabled HTML filter.
   */
  public function testEveryFormatFiltersHtml(): void {
    $files = glob(dirname(__DIR__, 7) . '/config/sync/filter.format.*.yml') ?: [];
    $this->assertNotEmpty($files, 'The exported configuration has text formats.');
    foreach ($files as $file) {
      $format = Yaml::decode((string) file_get_contents($file));
      $filters = $format['filters'] ?? [];
      $filtered = !empty($filters['filter_html']['status']) || !empty($filters['filter_html_escape']['status']);
      $this->assertTrue($filtered, basename($file) . ' restricts or escapes HTML.');
    }
  }

}
