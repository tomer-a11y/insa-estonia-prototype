# Third-party software and licences

Annex 7, section 6 asks for the third-party software the solution uses and its licences. This list is generated from `composer licenses` (Composer packages) and completed by hand for the assets the theme bundles, the interface translations, the sample images and the test tools. Generated on 26 November 2026, from `composer.lock` at build step 15.

**The site's own code** (`web/modules/custom`, `web/themes/custom`, configuration, recipe, tests and docs) is licensed **GPL-2.0-or-later**, as declared in `composer.json`. Every component below is compatible with it. Nothing used is paid or licence-restricted (CLAUDE.md).

## Summary

| Group | Count | Licences |
| --- | --- | --- |
| Composer packages that run the site | 98 | MIT (78), GPL-2.0-or-later (11), BSD-3-Clause (6), BSD-2-Clause (3) |
| Composer packages for development and tests only (not deployed) | 85 | MIT (46), BSD-3-Clause (27), Apache-2.0 (8), GPL-2.0-or-later (3), BSD-2-Clause (1) |
| Bundled assets: design tokens, font, icons | 3 | MIT, Apache-2.0 |
| Interface translations (`translations/`) | 10 files | GPL-2.0-or-later |
| Sample images | 6 | CC0 1.0 |
| Browser test tools (`tests/playwright`, not deployed) | 2 | Apache-2.0, MPL-2.0 |

Apache-2.0 is compatible with GPL-2.0-or-later through GPL version 3; the fonts and icons are separate asset files, not code linked into Drupal (docs/DESIGN.md). MPL-2.0 (axe-core) is used only by the test suite.

## Assets bundled in the theme

| Asset | Version | Licence | Licence text | Source |
| --- | --- | --- | --- | --- |
| TEDI design tokens (colours, type scale, spacing, radii, focus) | TEDI Core 6.14.0 | MIT | `web/themes/custom/insa/css/TEDI-LICENSE.txt` | [@tedi-design-system/core](https://www.npmjs.com/package/@tedi-design-system/core) |
| Roboto font files (Latin, Latin Extended, Cyrillic) | 2.137 | Apache-2.0 | `web/themes/custom/insa/fonts/LICENSE-Apache-2.0.txt` | [googlefonts/roboto-2](https://github.com/googlefonts/roboto-2) |
| Material Symbols icons (Outlined, 24 px), a subset as an inline SVG sprite (`templates/misc/icon-sprite.html.twig`) | Material Symbols | Apache-2.0 | `web/themes/custom/insa/icons/LICENSE-Apache-2.0.txt` | [google/material-design-icons](https://github.com/google/material-design-icons) |

## Interface translations

The Estonian and Russian `.po` files in `translations/` are the community translations of Drupal core 11.4.14, Canvas 1.13.0, Canvas Translate 1.0.0-beta1, Pathauto 1.16 and Token 1.18, downloaded from localize.drupal.org (DECISIONS.md, D3.4). Translations on localize.drupal.org are licensed GPL-2.0-or-later. The `.po` files of the theme and the custom modules are part of the site's own code.

## Sample images

All in `recipes/insa_site/content/file/`.

| File | What | Author and source | Licence |
| --- | --- | --- | --- |
| `kogukond.jpg` | Home page hero photo | "Business Woman" by Direct Media, [StockSnap](https://stocksnap.io/photo/business-woman-FPQIEQBMPA), found through [Openverse](https://openverse.org/image/813aa247-80b2-44a0-aaf2-9661464b2406). Re-encoded at 960 × 640 without metadata | **CC0 1.0** (public domain dedication). No attribution required; given here anyway. See DECISIONS.md, D16.3 |
| `eesti-keele-oppimine.png`, `saabumine.png`, `tagasitulek.png`, `maailm.png`, `noustamine.png` | Five illustrations | Drawn for this project by a script using PHP's GD library, with no third-party parts | **CC0 1.0**. See D13.2 |

All other sample content (texts, contacts, dates) is invented for the demonstration.

## Browser test tools

| Package | Version | Licence |
| --- | --- | --- |
| `@playwright/test` | 1.65.0 | Apache-2.0 |
| `@axe-core/playwright` (with `axe-core`) | 4.14.0 | MPL-2.0 |

Their own dependencies are listed in `tests/playwright/package-lock.json`. They run only in development and CI.

## Composer packages that run the site

| Package | Version | Licence |
| --- | --- | --- |
| `asm89/stack-cors` | v2.4.0 | MIT |
| `chi-teck/drupal-code-generator` | 4.2.0 | GPL-2.0-or-later |
| `composer/installers` | v2.3.0 | MIT |
| `composer/semver` | 3.4.4 | MIT |
| `consolidation/annotated-command` | 4.10.6 | MIT |
| `consolidation/config` | 3.2.2 | MIT |
| `consolidation/filter-via-dot-access-data` | 2.0.3 | MIT |
| `consolidation/log` | 3.1.3 | MIT |
| `consolidation/output-formatters` | 4.7.2 | MIT |
| `consolidation/robo` | 5.2.4 | MIT |
| `consolidation/self-update` | 3.2.1 | MIT |
| `consolidation/site-alias` | 4.1.3 | MIT |
| `consolidation/site-process` | 6.1.0 | MIT |
| `dflydev/dot-access-data` | v3.0.3 | MIT |
| `doctrine/lexer` | 3.0.3 | MIT |
| `drupal/canvas` | 1.13.0 | GPL-2.0-or-later |
| `drupal/canvas_translate` | 1.0.0-beta1 | GPL-2.0-or-later |
| `drupal/core` | 11.4.14 | GPL-2.0-or-later |
| `drupal/core-composer-scaffold` | 11.4.14 | GPL-2.0-or-later |
| `drupal/core-recipe-unpack` | 11.4.14 | GPL-2.0-or-later |
| `drupal/core-recommended` | 11.4.14 | GPL-2.0-or-later |
| `drupal/ctools` | 4.1.2 | GPL-2.0-or-later |
| `drupal/pathauto` | 1.16.0 | GPL-2.0-or-later |
| `drupal/token` | 1.18.0 | GPL-2.0-or-later |
| `drush/drush` | 13.8.1 | GPL-2.0-or-later |
| `egulias/email-validator` | 4.0.5 | MIT |
| `grasmash/expander` | 3.0.1 | MIT |
| `grasmash/yaml-cli` | 3.2.1 | MIT |
| `guzzlehttp/guzzle` | 7.17.0 | MIT |
| `guzzlehttp/promises` | 2.6.2 | MIT |
| `guzzlehttp/psr7` | 2.13.6 | MIT |
| `justinrainbow/json-schema` | 6.8.2 | MIT |
| `kevinrob/guzzle-cache-middleware` | 6.0.0 | MIT |
| `laravel/prompts` | v0.3.28 | MIT |
| `league/container` | 4.2.5 | MIT |
| `marc-mabe/php-enum` | v4.7.2 | BSD-3-Clause |
| `masterminds/html5` | 2.12.0 | MIT |
| `mck89/peast` | v1.17.7 | BSD-3-Clause |
| `nikic/php-parser` | v5.9.0 | BSD-3-Clause |
| `pear/archive_tar` | 1.6.1 | BSD-2-Clause |
| `pear/console_getopt` | v1.4.3 | BSD-2-Clause |
| `pear/pear-core-minimal` | v1.10.18 | BSD-3-Clause |
| `pear/pear_exception` | v1.0.2 | BSD-2-Clause |
| `phootwork/collection` | v3.2.3 | MIT |
| `phootwork/lang` | v3.2.3 | MIT |
| `php-tuf/composer-stager` | v2.1.1 | MIT |
| `phpowermove/docblock` | v4.0 | MIT |
| `psr/cache` | 3.0.0 | MIT |
| `psr/container` | 2.0.2 | MIT |
| `psr/event-dispatcher` | 1.0.0 | MIT |
| `psr/http-client` | 1.0.3 | MIT |
| `psr/http-factory` | 1.1.0 | MIT |
| `psr/http-message` | 2.0 | MIT |
| `psr/log` | 3.0.2 | MIT |
| `psy/psysh` | v0.12.24 | MIT |
| `ralouphie/getallheaders` | 3.0.3 | MIT |
| `revolt/event-loop` | v1.0.9 | MIT |
| `sebastian/diff` | 6.0.2 | BSD-3-Clause |
| `symfony/cache` | v7.4.24 | MIT |
| `symfony/cache-contracts` | v3.8.1 | MIT |
| `symfony/console` | v7.4.24 | MIT |
| `symfony/dependency-injection` | v7.4.24 | MIT |
| `symfony/deprecation-contracts` | v3.7.1 | MIT |
| `symfony/error-handler` | v7.4.22 | MIT |
| `symfony/event-dispatcher` | v7.4.17 | MIT |
| `symfony/event-dispatcher-contracts` | v3.7.1 | MIT |
| `symfony/filesystem` | v7.4.24 | MIT |
| `symfony/finder` | v7.4.24 | MIT |
| `symfony/http-foundation` | v7.4.24 | MIT |
| `symfony/http-kernel` | v7.4.24 | MIT |
| `symfony/mailer` | v7.4.24 | MIT |
| `symfony/mime` | v7.4.24 | MIT |
| `symfony/polyfill-ctype` | v1.37.0 | MIT |
| `symfony/polyfill-iconv` | v1.43.0 | MIT |
| `symfony/polyfill-intl-grapheme` | v1.43.3 | MIT |
| `symfony/polyfill-intl-idn` | v1.43.0 | MIT |
| `symfony/polyfill-intl-normalizer` | v1.43.0 | MIT |
| `symfony/polyfill-mbstring` | v1.43.3 | MIT |
| `symfony/polyfill-php80` | v1.43.0 | MIT |
| `symfony/polyfill-php81` | v1.38.1 | MIT |
| `symfony/polyfill-php83` | v1.43.0 | MIT |
| `symfony/polyfill-php84` | v1.43.0 | MIT |
| `symfony/polyfill-php85` | v1.44.0 | MIT |
| `symfony/polyfill-php86` | v1.43.0 | MIT |
| `symfony/process` | v7.4.24 | MIT |
| `symfony/psr-http-message-bridge` | v7.4.24 | MIT |
| `symfony/routing` | v7.4.24 | MIT |
| `symfony/runtime` | v7.4.24 | MIT |
| `symfony/serializer` | v7.4.24 | MIT |
| `symfony/service-contracts` | v3.7.3 | MIT |
| `symfony/string` | v7.4.24 | MIT |
| `symfony/translation-contracts` | v3.7.1 | MIT |
| `symfony/validator` | v7.4.24 | MIT |
| `symfony/var-dumper` | v7.4.24 | MIT |
| `symfony/var-exporter` | v7.4.22 | MIT |
| `symfony/yaml` | v7.4.24 | MIT |
| `twig/html-extra` | v3.31.1 | MIT |
| `twig/twig` | v3.31.1 | BSD-3-Clause |

## Composer packages for development and tests only

Installed by `composer install` locally and in CI (`require-dev`), not needed on the public test environment.

| Package | Version | Licence |
| --- | --- | --- |
| `behat/mink` | v1.13.0 | MIT |
| `behat/mink-browserkit-driver` | v2.3.0 | MIT |
| `brick/math` | 1.0.0 | MIT |
| `colinodell/psr-testlogger` | v1.3.1 | MIT |
| `composer/ca-bundle` | 1.6.1 | MIT |
| `composer/class-map-generator` | 1.9.0 | MIT |
| `composer/composer` | 2.11.3 | MIT |
| `composer/metadata-minifier` | 1.0.1 | MIT |
| `composer/pcre` | 3.4.0 | MIT |
| `composer/spdx-licenses` | 1.6.0 | MIT |
| `composer/xdebug-handler` | 3.1.0 | MIT |
| `dealerdirect/phpcodesniffer-composer-installer` | v1.2.1 | MIT |
| `doctrine/deprecations` | 1.2.0 | MIT |
| `doctrine/instantiator` | 2.0.0 | MIT |
| `drupal/coder` | 8.3.31 | GPL-2.0-or-later |
| `drupal/core-dev` | 11.4.14 | GPL-2.0-or-later |
| `google/protobuf` | v5.36.2 | BSD-3-Clause |
| `lullabot/mink-selenium2-driver` | v1.7.4 | MIT |
| `lullabot/php-webdriver` | v2.0.7 | Apache-2.0 |
| `mglaman/phpstan-drupal` | 2.4.0 | MIT |
| `micheh/phpcs-gitlab` | 2.1.0 | BSD-3-Clause |
| `mikey179/vfsstream` | v1.6.12 | BSD-3-Clause |
| `myclabs/deep-copy` | 1.14.0 | MIT |
| `nyholm/psr7-server` | 1.1.0 | MIT |
| `open-telemetry/api` | 1.13.0 | Apache-2.0 |
| `open-telemetry/context` | 1.6.0 | Apache-2.0 |
| `open-telemetry/exporter-otlp` | 1.6.0 | Apache-2.0 |
| `open-telemetry/gen-otlp-protobuf` | 1.11.1 | Apache-2.0 |
| `open-telemetry/sdk` | 1.18.0 | Apache-2.0 |
| `open-telemetry/sem-conv` | 1.45.1 | Apache-2.0 |
| `phar-io/manifest` | 2.0.4 | BSD-3-Clause |
| `phar-io/version` | 3.2.1 | BSD-3-Clause |
| `php-http/discovery` | 1.20.0 | MIT |
| `php-http/guzzle7-adapter` | 1.1.0 | MIT |
| `php-http/httplug` | 2.4.1 | MIT |
| `php-http/promise` | 1.3.1 | MIT |
| `phpdocumentor/reflection-common` | 2.2.1 | MIT |
| `phpdocumentor/reflection-docblock` | 6.0.3 | MIT |
| `phpdocumentor/type-resolver` | 2.1.0 | MIT |
| `phpspec/prophecy` | v1.26.1 | MIT |
| `phpspec/prophecy-phpunit` | v2.5.0 | MIT |
| `phpstan/extension-installer` | 1.4.3 | MIT |
| `phpstan/phpdoc-parser` | 2.4.2 | MIT |
| `phpstan/phpstan` | 2.3.7 | MIT |
| `phpstan/phpstan-deprecation-rules` | 2.0.6 | MIT |
| `phpstan/phpstan-phpunit` | 2.1.4 | MIT |
| `phpunit/php-code-coverage` | 11.0.12 | BSD-3-Clause |
| `phpunit/php-file-iterator` | 5.1.1 | BSD-3-Clause |
| `phpunit/php-invoker` | 5.0.1 | BSD-3-Clause |
| `phpunit/php-text-template` | 4.0.1 | BSD-3-Clause |
| `phpunit/php-timer` | 7.0.1 | BSD-3-Clause |
| `phpunit/phpunit` | 11.5.58 | BSD-3-Clause |
| `ramsey/collection` | 2.1.1 | MIT |
| `ramsey/uuid` | 4.10.0 | MIT |
| `react/promise` | v3.3.0 | MIT |
| `sebastian/cli-parser` | 3.0.2 | BSD-3-Clause |
| `sebastian/code-unit` | 3.0.3 | BSD-3-Clause |
| `sebastian/code-unit-reverse-lookup` | 4.0.1 | BSD-3-Clause |
| `sebastian/comparator` | 6.3.3 | BSD-3-Clause |
| `sebastian/complexity` | 4.0.1 | BSD-3-Clause |
| `sebastian/environment` | 7.2.1 | BSD-3-Clause |
| `sebastian/exporter` | 6.3.2 | BSD-3-Clause |
| `sebastian/global-state` | 7.0.2 | BSD-3-Clause |
| `sebastian/lines-of-code` | 3.0.1 | BSD-3-Clause |
| `sebastian/object-enumerator` | 6.0.1 | BSD-3-Clause |
| `sebastian/object-reflector` | 4.0.1 | BSD-3-Clause |
| `sebastian/recursion-context` | 6.0.3 | BSD-3-Clause |
| `sebastian/type` | 5.1.3 | BSD-3-Clause |
| `sebastian/version` | 5.0.2 | BSD-3-Clause |
| `seld/jsonlint` | 1.12.2 | MIT |
| `seld/phar-utils` | 1.2.3 | MIT |
| `seld/signal-handler` | 2.0.2 | MIT |
| `sirbrillig/phpcs-variable-analysis` | v2.13.0 | BSD-2-Clause |
| `slevomat/coding-standard` | 8.22.1 | MIT |
| `squizlabs/php_codesniffer` | 3.13.6 | BSD-3-Clause |
| `staabm/side-effects-detector` | 1.0.5 | MIT |
| `symfony/browser-kit` | v7.4.24 | MIT |
| `symfony/css-selector` | v7.4.22 | MIT |
| `symfony/dom-crawler` | v7.4.22 | MIT |
| `symfony/lock` | v7.4.24 | MIT |
| `symfony/polyfill-php73` | v1.37.0 | MIT |
| `tbachert/spi` | v1.0.5 | Apache-2.0 |
| `theseer/tokenizer` | 1.3.1 | BSD-3-Clause |
| `webflo/drupal-finder` | 1.3.1 | GPL-2.0-or-later |
| `webmozart/assert` | 2.5.1 | MIT |
