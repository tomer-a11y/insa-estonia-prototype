# Modules and packages

Every Drupal module and theme enabled on the site, and every package in `composer.json`, with the reason it's there. Spec section 1A names the allowed set. Anything outside it needs an entry here before it's added.

## Contributed Drupal modules

Security advisory coverage is taken from drupal.org's release feed (`updates.drupal.org/release-history/<project>/current`), checked on 2026-11-26.

| Module | Version (constraint) | Licence | Security advisory coverage | Why |
| --- | --- | --- | --- | --- |
| `canvas` | 1.13.0 (`^1.2`) | GPL-2.0-or-later | Covered | Visual page building from Single Directory Components: the home page, content templates and global regions (spec 1A) |
| `canvas_translate` | 1.0.0-beta1 (exact pin) | GPL-2.0-or-later | **Not covered** (beta) | Translation UI for Canvas content. Core's content translation UI can't translate component trees. Pin, code review and fallback are in DECISIONS.md, D2.1 |
| `pathauto` | 1.16.0 (`^1.16`) | GPL-2.0-or-later | Covered | Per-language URL alias patterns (spec section 2) |
| `token` | 1.18.0 | GPL-2.0-or-later | Covered | Required by `pathauto` (tokens in alias patterns) |

### Downloaded but not enabled

| Package | Version | Licence | Why it's in `composer.lock` |
| --- | --- | --- | --- |
| `drupal/ctools` | 4.1.2 | GPL-2.0-or-later | Required by `drupal/pathauto`'s `composer.json`, but the Pathauto module doesn't depend on it, so it stays disabled |

## Core modules

The minimal install profile already enables `block`, `dblog`, `dynamic_page_cache`, `field`, `filter`, `mysql`, `node`, `page_cache`, `path_alias`, `system`, `text`, `update` and `user`.

Named in spec section 1A: `language`, `content_translation`, `config_translation`, `locale`, `content_moderation`, `workflows`, `views`, `views_ui`, `taxonomy`, `menu_ui`, `path`, `media`, `media_library`, `responsive_image`, `options`, `link`, `telephone`, `datetime`, `datetime_range`.

Enabled automatically as dependencies of those:

| Module | Required by |
| --- | --- |
| `breakpoint` | `responsive_image` |
| `ckeditor5`, `editor` | `canvas`, `canvas_translate` (rich-text props are edited with CKEditor 5) |
| `file`, `image` | `canvas`, `media` |
| `menu_link_content` | `menu_ui` |
| `token` | `pathauto` |

Added with a reason (not in spec section 1A):

| Module | Why |
| --- | --- |
| `toolbar` | Admin menu bar for administrators and evaluators, who need a usable admin interface (Annex 7, 3.9 and 5.1). Chosen over core's Navigation module, which requires Layout Builder, a second page builder that CLAUDE.md excludes (D6.9) |

The install profile is core's `minimal` (DECISIONS.md, D1.3): the content model, theme and roles are all the site's own, so the standard profile's content types and blocks would only be removed again.

## Themes

| Theme | Why |
| --- | --- |
| `insa` (custom) | Default front-end theme: TEDI tokens, page frame and, from step 7, the component library |
| `claro` (core) | Administration theme, also used on content edit forms. It's core's accessible admin theme, so evaluators get a usable admin interface (Annex 7, 3.9 and 5.1) |
| `canvas_stark` | Ships with Canvas. Canvas installs it and uses it only for its own editor routes; Canvas reports an error if it's missing |

Stark, the minimal profile's theme, was uninstalled in step 6.

## Custom modules

| Module | Why |
| --- | --- |
| `insa_core` | Site-specific code: the component library page (D7.1), the Views filter by term key (D8.2), the translation notice and counselling contact blocks (D9.2, D9.3), the security headers (D9.4), field constraints and node form groups (D9.5, D9.6), the Canvas template helper blocks (D10.3, D11.1), the import of published content (D11.3), the general counselling point (D11.4), news dates in exports (D11.5) and the front page by alias (D11.10) |
| `insa_review` | Read-only reports for evaluators at `/admin/reports/insa`: content types and fields, modules and themes, roles and permissions, configuration. Core's own pages for these need permissions that also allow changes (spec section 5, D12.3) |

## Development and build tooling

These are Composer and npm packages, not Drupal modules. Drush also ships with the site because installation and deployment use it. The rest are development dependencies and never reach the public site.

| Package | Version | Licence | Why |
| --- | --- | --- | --- |
| `drush/drush` | 13.8.1 | GPL-2.0-or-later | Command-line install, configuration export and import, deployment |
| `drupal/core-dev` | 11.4.14 | GPL-2.0-or-later | Drupal's own test and quality toolset: PHPUnit, PHPCS with the Drupal Coder standards, PHPStan with `mglaman/phpstan-drupal` |
| `phpstan/phpstan-deprecation-rules` | 2.0.6 | MIT | Reports deprecated Drupal and PHP API use, keeping custom code ready for Drupal 12 |
| `@playwright/test` (npm, `tests/playwright`) | 1.65.0 | Apache-2.0 | End-to-end and keyboard tests (spec section 6). Runs inside DDEV; Chromium is installed into the DDEV web image (`.ddev/web-build/Dockerfile.playwright`) |
| `@axe-core/playwright` (npm, `tests/playwright`) | 4.14.0 | MPL-2.0 | Automated accessibility checks with axe (spec section 6) |

## Front-end assets in theme `insa`

These ship with the site and aren't packages. Sources and reasons are in `docs/DESIGN.md`.

| Asset | Version | Licence | Why |
| --- | --- | --- | --- |
| TEDI design token values (`css/tokens.css`) | TEDI Core 6.14.0 | MIT (`css/TEDI-LICENSE.txt`) | The Estonian state design system |
| Roboto font files (`fonts/`) | 2.137, as shipped by TEDI Core 6.14.0 | Apache-2.0 (`fonts/LICENSE-Apache-2.0.txt`) | TEDI's typeface, self-hosted, Latin and Cyrillic |
| Material Symbols icon shapes (`templates/misc/icon-sprite.html.twig`) | Outlined, 24 px | Apache-2.0 (`icons/LICENSE-Apache-2.0.txt`) | TEDI's icon family, as an inline SVG sprite |
