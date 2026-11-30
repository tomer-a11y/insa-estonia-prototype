# Integratsiooni Sihtasutus sample website

Sample work for public procurement 316507 (Annex 7). It's a service-based website built on Drupal 11 with Drupal Canvas and Single Directory Components.

The current state of the build, the decisions waiting for review and what is left for people are in [`docs/STATUS.md`](docs/STATUS.md).

## Requirements

- [Docker](https://docs.docker.com/engine/install/) (or a Docker-compatible runtime)
- [DDEV](https://docs.ddev.com/en/stable/users/install/ddev-installation/) 1.25 or later

Nothing else is needed on the host. PHP, Composer, Drush, the web server and the database all run inside DDEV.

## Run it locally

```bash
git clone <repository URL> insa
cd insa
ddev start
ddev insa-install
```

`ddev insa-install` installs the Composer dependencies, installs Drupal from the exported configuration in `config/sync`, creates the sample content from the site recipe, imports the Estonian and Russian interface translations from the committed files in `translations/` (no network needed for this) and creates the evaluator account `hindaja`. At the end it prints a one-time administrator login link and the evaluator's password, which is generated on every install and stored nowhere else. It replaces the local database every time it runs.

The site is in Estonian (default, also served at `/`), English and Russian, under the URL prefixes `/et`, `/en` and `/ru`.

The site runs at **https://insa.ddev.site**. If your DDEV router uses non-default ports, `ddev describe` lists the actual URLs. If the browser warns about the certificate, run `mkcert -install` once or use the `http://` URL from `ddev describe`.

### Accounts on the local site

| Account | How to log in |
| --- | --- |
| `admin` (role Administraator) | The one-time link `ddev insa-install` prints, or a new one with `ddev drush user:login` |
| `hindaja` (role Hindaja, the evaluator) | The password `ddev insa-install` prints at the end. It isn't stored anywhere; set a new one with `ddev drush user:password hindaja '<password>'` |

The public test environment gets its own evaluator password at deployment, given only in the submission document (docs/DECISIONS.md, D12.4).

### Where things are

| Path | What |
| --- | --- |
| `/et`, `/en`, `/ru` | Home page (a Canvas page) |
| `/et/teenused`, `/en/services`, `/ru/uslugi` | Service list with filters |
| `/et/admin/content`, `/et/admin/content/pages` | Content and Canvas pages |
| `/canvas` | The Canvas editor: pages, templates, global header and footer |
| `/canvas/app/canvas_translate` | Canvas Translate |
| `/et/admin/reports/insa` | Read-only review reports (evaluator) |
| `/en/insa/components` | Component library: every component of theme `insa` with example values |

## Checks

```bash
ddev exec vendor/bin/phpcs                                # Drupal + DrupalPractice standards
ddev exec vendor/bin/phpstan analyse                      # PHPStan level 6
ddev exec vendor/bin/phpunit -c web/core web/modules/custom
ddev drush config:status                                  # must report no differences
ddev exec -d /var/www/html/tests/playwright npm ci        # once: test dependencies
ddev exec -d /var/www/html/tests/playwright npx playwright install chromium
ddev exec -d /var/www/html/tests/playwright sudo npx playwright install-deps chromium
ddev exec -d /var/www/html/tests/playwright npx playwright test   # accessibility (axe) and end-to-end tests
```

Playwright and its Chromium run inside the DDEV web container; nothing needs to
be installed on the host. The browser tests expect a site installed with
`ddev insa-install`: they log in as the generated `hindaja` evaluator and verify
its permitted reports and denied administrative routes. The suite also checks
the documented journey in et, ru and en at 375, 834 and 1440 px, keyboard
navigation, the language switcher, response security headers, and axe on every
page state listed in `docs/ACCESSIBILITY.md`. Run
`npx playwright install chromium` and
`sudo npx playwright install-deps chromium` after `npm ci` and after rebuilding
the DDEV container.

To regenerate the journey screenshots in `docs/screenshots/` (without test content):

```bash
ddev exec -d /var/www/html/tests/playwright env SCREENSHOTS=1 npx playwright test tests/journey.spec.mjs -g "journey /"
```

The design screenshots in `docs/screenshots/design/` are retained reference
images. Their original generation script was not recovered.

The component library, with every component of theme `insa` and its example values, is at `/en/insa/components` (administrator only).

GitHub Actions (`.github/workflows/ci.yml`) runs the same checks, a full install in DDEV and the Playwright tests on every push.

## Repository layout

| Path | Contents |
| --- | --- |
| `config/sync/` | Exported Drupal configuration |
| `web/modules/custom/` | Custom modules |
| `web/themes/custom/` | Theme `insa` with the component library |
| `recipes/` | Site recipe and sample content |
| `translations/` | Estonian and Russian interface translations for Drupal core and the contributed modules, read locally during install |
| `.ddev/` | Local environment, including the `insa-install` command |
| `tests/playwright/` | Browser tests: journey, accessibility (axe), evaluator access, roles |
| `docs/` | Documentation, listed below |

## Documentation

| File | Contents |
| --- | --- |
| [`docs/STATUS.md`](docs/STATUS.md) | State of the build, decisions waiting for review, what's left for people |
| [`docs/SPEC.md`](docs/SPEC.md) | The build specification, traced to Annex 7 |
| [`docs/DECISIONS.md`](docs/DECISIONS.md) | Every decision, check result and deviation, by build step |
| [`docs/MODULES.md`](docs/MODULES.md) | Every module and package, and why it's there |
| [`docs/DESIGN.md`](docs/DESIGN.md) | Colours, typography, hierarchy and components: the justification and where each value comes from |
| [`docs/DESIGN-GAPS.md`](docs/DESIGN-GAPS.md) | Each component and page pattern compared with TEDI's, and what was changed |
| [`docs/USER-JOURNEY.md`](docs/USER-JOURNEY.md) | The documented journey "I am learning Estonian", with the live URLs and screenshots; the newcomer's and the returnee's journeys |
| [`docs/ACCESSIBILITY.md`](docs/ACCESSIBILITY.md) | Accessibility results, issues fixed, and the manual check table |
| [`docs/EVALUATOR-GUIDE.md`](docs/EVALUATOR-GUIDE.md) | Guide for the authority's evaluators |
| [`docs/LICENCES.md`](docs/LICENCES.md) | Third-party software, assets and their licences |
| [`docs/AI-USE.md`](docs/AI-USE.md) | How AI was used, step by step, and its estimated share |
| [`docs/PRE-EXISTING.md`](docs/PRE-EXISTING.md) | Components that existed before this task (none) |
| [`docs/screenshots/`](docs/screenshots/) | `journey/`: the documented journey at 375 px. The files `journey-*.png`: every step of the journey test in three languages at 375, 834 and 1440 px. `design/`: the before and after screenshots of the TEDI design pass |
