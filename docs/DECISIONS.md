# Decisions

This file records the architecture decisions, the results of every **VERIFY** item in `docs/SPEC.md`, and every deviation from the spec, each with its reason. The newest entries go at the end of each section.

## Repository-history boundary and recovery (30 November 2026)

The original step-by-step history was on a development machine that is no
longer available. The repository history starts at import commit `11e0008`;
the earlier build-step commits are not present here. The documented decisions
below preserve the available decision record and do not claim that those
historical commits exist in this Git history.

Recreated on 30 November 2026 from `docs/SPEC.md`, this decision file,
`docs/USER-JOURNEY.md` and `README.md`: `.ddev/config.yaml`,
`.ddev/commands/web/insa-install`, `phpcs.xml.dist`, `phpstan.neon.dist`,
`.github/workflows/ci.yml`, and `tests/playwright/` (package manifest, lock,
configuration and journey, accessibility, evaluator, language and security
tests). The install command also points DDEV's generated settings at the
committed config sync directory on a fresh checkout. The first hosted run
stopped at install because that path was not set. A second run stopped because
Drush's `recipe:apply` command does not accept `--yes`; it has been removed.
The third showed that Drush resolves the recipe path from Drupal's root; the
install command now passes its absolute project path. The fourth run applied
the recipe but showed that LocaleCommands also requires absolute paths; both
translation directory paths are now absolute. The workflow redacts generated
installation credentials from its logs. The fifth run completed install,
configuration and PHPCS, then PHPStan rejected duplicate extensions already
loaded by Composer; the redundant explicit includes are removed. The sixth
run's summary parser also encountered PHPStan's leading configuration note, so
it now extracts the JSON document before counting. The seventh run passed
PHPStan and PHPUnit, but the PHPUnit summary parser expected attributes on the
XML root; it now counts individual test cases. Playwright then showed Chromium
needed system libraries absent from the DDEV image; CI and the README now
install those dependencies inside DDEV. The ninth run reached browser tests
and exposed duplicate home-link matches plus the wrong evaluator submit
selector; the tests now scope links to main content and handle either submit
element. The tenth hosted run passed the fresh install and all tests; exact
counts are recorded in `docs/STATUS.md`. The server did not install Docker or
DDEV and did not change the live site.

## Architecture: why Drupal Canvas and Single Directory Components

Spec reference: section 1A.

- **One component library for editors and developers.** The same Single Directory Component (SDC) appears in Canvas, in content templates and in Views output, so markup is never duplicated.
- **Editors compose from approved parts.** Editors build and edit the home page visually, but only from approved, accessible components. This keeps the site consistent with the TEDI design system.
- **Translations cannot drift apart.** Canvas translations are symmetric: every language shares one component tree and only translatable inputs differ, so a page can't end up with a different layout in each language.
- **Structured content stays structured.** Services, events and counselling points keep their data in fields, so they can later be imported from PESA and reused in lists and filters. Canvas handles presentation only.
- **A maintained path from the current site.** The existing site uses Layout Builder. Canvas is Drupal's maintained successor for visual page building, and the SDC library can also render inside Layout Builder during a gradual migration.

## Step 1: Scaffold (2026-11-26)

### D1.1 Drupal core 11.4

- **Decision:** `drupal/core-recommended` at `^11.4`. 11.4.14 is installed, scaffolded from `drupal/recommended-project` 11.4.14.
- **Reason:** CLAUDE.md requires the latest supported Drupal 11 minor. On 2026-11-26, drupal.org's release feed (`updates.drupal.org/release-history/drupal/current`) listed these supported branches: 10.6, 11.3, 11.4, 11.5 and 12.0. 11.5 and 12.0 are still in beta, so 11.4 is the newest stable 11.x minor. 11.4.14 is a security release and isn't flagged insecure.
- **Follow-up:** If 11.5.0 is stable before submission, `composer update "drupal/core-*" -W` moves to it within the existing constraint. Re-check before tagging the submission.

### D1.2 PHP 8.3 and MariaDB 10.11

- **Decision:** `.ddev/config.yaml` pins PHP 8.3 and MariaDB 10.11. `composer.json` sets `config.platform.php` to 8.3.0, so the lock file always resolves for PHP 8.3.
- **Reason:** Spec section 1A. The DB is pinned explicitly because the DDEV 1.25 default is MariaDB 11.8.
- **VERIFY against the hosting target:** open. Hosting isn't chosen yet (spec section 9); re-check in step 17.

### D1.3 Install profile: minimal, then install from existing configuration

- **Decision:** The site was first installed with the `minimal` profile and exported to `config/sync`. Every later install runs `drush site:install minimal --existing-config`.
- **Reason:** The content model is fully custom (spec section 3), and `standard` would add content types, fields and a comment system that would then have to be removed. Spec section 7 asks that this choice be recorded. The site recipe adds the sample content in step 13.

### D1.4 `ddev insa-install` exists from step 1

- **Decision:** `.ddev/commands/web/insa-install` is created now, in its first version: Composer install, install from `config/sync`, cache rebuild, one-time login link. Steps 3, 12 and 13 extend it with interface translations, the evaluator account and sample content.
- **Reason:** It makes the step 1 site reproducible from the repository, as CLAUDE.md requires: nothing may exist only in the database. The spec lists it in section 7 without tying it to a step.

### D1.5 DDEV project name `insa`

- **Decision:** The DDEV project is named `insa`, so the site runs at `https://insa.ddev.site`.
- **Reason:** It's short and matches the `insa_` naming rule. Router ports are left to each machine's global DDEV config, so the project config works on any machine.

### D1.6 No secrets in site settings (historical decision notes)

- **Historical note:** The unavailable development-machine notes say
  `web/sites/default/settings.php` was committed and set
  `config_sync_directory` to `../config/sync`, used DDEV-generated database
  settings and read the hash salt from `DRUPAL_HASH_SALT`. That file is not in
  the imported repository, so the earlier commit cannot be verified.
- **Recovery:** `ddev insa-install` points DDEV's generated settings at the
  committed `config/sync` directory before installing. It does not store a
  database password or hash salt in the repository.

### D1.7 Development tooling

- **Decision:** `drush/drush` ^13.8, plus as dev dependencies `drupal/core-dev` ^11.4 (PHPUnit, PHPCS with Coder, PHPStan with phpstan-drupal) and `phpstan/phpstan-deprecation-rules` ^2. The Composer plugin `tbachert/spi`, which arrives through core-dev's OpenTelemetry packages, is explicitly disallowed in `allow-plugins`.
- **Reason:** These are the tools spec section 6 names. The deprecation rules report deprecated Drupal APIs, which keeps custom code ready for Drupal 12. Nothing in the project needs `tbachert/spi`'s generated service-provider loader, and an explicit `false` keeps non-interactive installs from prompting.

### D1.8 Quality tools on an empty custom directory (deviation in CI)

Results on 2026-11-26, with `web/modules/custom` and `web/themes/custom` holding only `.gitkeep`:

| Tool | Version | Result |
| --- | --- | --- |
| PHPCS | 3.13.6, Coder 8.3.31 | Exit 0 |
| PHPUnit | 11.5.58 | Exit 0, "No tests executed!" |
| PHPStan | 2.3.7 | Exit 1, "No files found to analyse." |

- **Decision:** While no custom PHP file exists, the CI PHPStan step skips the analysis and logs a notice instead of failing.
- **Reason:** PHPStan 2 treats an empty file set as an error. That isn't a code finding, and spec step 1 requires CI to pass on an empty custom directory.
- **Follow-up:** Remove the guard in the build step that adds the first custom PHP file (step 6 if the theme gets an `insa.theme`, otherwise step 9).

### D1.9 CI configuration in the historical development notes

- **Historical note:** The unavailable development-machine notes describe two
  jobs named `static` and `install`, and say their commands were run locally.
  Those notes do not validate the workflow recreated in this recovery.
- **Recovery:** `.github/workflows/ci.yml` was missing from the imported
  repository and was recreated on 30 November 2026 as one DDEV job. It has not
  been run on this server; validation is pending in GitHub Actions.
- **Follow-up:** The fresh `.ddev/config.yaml` includes
  `SIMPLETEST_DB` and `BROWSERTEST_OUTPUT_DIRECTORY`.

### D1.10 Branch choice in the historical notes

- **Historical note:** The development-machine notes describe `main` as the
  intended branch and one commit per build step. Those earlier step commits are
  not present in the repository history.
- **Current repository:** work is on `master`; do not infer or claim the lost
  step-by-step commit history.

### D1.11 Look-ahead for step 2 (no change made)

A Composer dry run against core 11.4.14 showed:

- `drupal/canvas` resolves to 1.13.0 and `drupal/pathauto` to 1.16.0 (with `drupal/token` 1.18.0 and `drupal/ctools` 4.1.2).
- `drupal/canvas_translate` has **no stable release**. The newest is 1.0.0-beta1, and it resolves only with an explicit `^1.0@beta` constraint.
- Spec section 9 already flags that Canvas Translate has no security advisory coverage. Being a beta adds to that risk. Step 2 records the decision.

## Step 2: Canvas, Canvas Translate, Pathauto and core modules (2026-11-26)

### D2.1 Canvas Translate pinned to exactly 1.0.0-beta1 (resolves D1.11)

- **Decision (user, 2026-11-26):** `composer.json` requires `"drupal/canvas_translate": "1.0.0-beta1"`, an exact version rather than a range, so the module changes only through a deliberate, reviewed update. `composer validate` warns that exact constraints "should be avoided". We accept that warning on purpose.
- **What it is:** A translation UI for Canvas content, shown inside the Canvas editor as a Canvas page extension. It's needed because Drupal core's content translation UI can't translate Canvas component trees (spec section 1A). The Canvas "Translations" guide says core "does not currently support translating Canvas content".
- **Drupal CMS uses it.** Since Drupal CMS 2.2.0 (released 25 September 2026), Drupal CMS uses Canvas Translate for translation inside the Canvas editor. The release notes say: "Canvas now fully supports translation and we're using Canvas Translate to provide the translation management within the canvas editor" (https://www.drupal.org/project/cms/releases/2.2.0). The Multilingual recipe (`drupal_cms_multilingual`) installs it. `drupal/cms` 2.2.10 requires `drupal/canvas_translate` at `@alpha` stability (checked with `composer show -a drupal/cms 2.2.10`).
- **Not security-covered.** drupal.org's release feed for 1.0.0-beta1 says: "Beta releases are not covered by Drupal security advisories." The Canvas guide calls the module "experimental".
- **Code review:** done on 2026-11-26. Findings and their consequences are in D2.1a.
- **Fallback: TMGMT (`drupal/tmgmt`) with its "Drupal user" translator (`tmgmt_local`).** The Canvas "Translations" guide (https://project.pages.drupalcode.org/canvas/guides/translations/, also shipped in Canvas 1.13.0 at `docs/user/src/content/docs/guides/translations.mdx`) documents TMGMT and Canvas Translate as the two ways to translate Canvas content: "You can use either TMGMT or the experimental Canvas Translate module." Its TMGMT walkthrough uses `tmgmt_local` and warns that "the Drupal user translation capabilities are very basic". Making TMGMT with `tmgmt_local` our fallback is our own decision; the guide doesn't call it a fallback. TMGMT isn't installed, and adding it would need an entry in `docs/MODULES.md`.
- **Not enabled:** the bundled submodule `canvas_translate_ai`, which needs the AI module.
- **Permission:** the module's only permission is restricted. See D2.6.

### D2.1a Code review of `canvas_translate` 1.0.0-beta1

- **Method:**
  - An AI sub-agent did a static, read-only review of the PHP, the routes and services, the install and update hooks, and the built JavaScript bundle (`extension/dist/index.global.js`) against its TypeScript sources.
  - The main agent re-checked both medium findings in the code: the draft-key filter in `ApiTranslateController::saveDraft` (around line 583), `RichTextGuard::lockValues()`, `TranslatableFieldGlue::applyValuesToComponents()`, and the `access('update')` checks. Some line numbers in the sub-agent's report were off; the behaviour it describes matches the code.
  - **No dynamic test has been run yet.**
  - Person review of these findings is pending (`docs/AI-USE.md`).
- **What is sound:**
  - All 13 write routes require `translate canvas content` and a CSRF header token (`_csrf_request_header_token`). The 5 GET routes are read-only.
  - Each request also checks entity `update` access on the page or config entity concerned.
  - Language codes are checked against the site's configured languages, and the source language is rejected.
  - No unserialisation, `eval` or dynamic class names; no `#markup` or `Markup::create` with input.
  - No file serving or path traversal. The only redirect goes to an internal page path built from an integer ID.
  - No outbound HTTP calls, telemetry or analytics in the PHP or the bundle; the bundle calls only same-origin endpoints. Distinctive strings and all API paths in the bundle match the shipped sources, and the module's upstream CI fails when the bundle differs from a fresh build.
  - The packaging leftovers (`.claude/`, `openspec/`, `AGENTS.md`) are Markdown and YAML with no secrets. Drupal's `.htaccess` and DDEV's nginx configuration block the hidden directories.

| Severity | Finding | Consequence for this project |
| --- | --- | --- |
| Medium | **Draft keys aren't limited to the strings meant for translation.** Any string key starting with `components.` is kept in a draft, and the rich-text format lock (`lockValues()`) covers only the standard key spelling. At publish and preview, `applyValuesToComponents()` writes any `components.<delta>.<path>` key into the component inputs, and `(int)` turns `00` into delta 0. A request crafted outside the UI could therefore change parts of an input other than its text, for example a rich-text prop's `format`. The review screens show only the standard keys. | Stored XSS would need an unfiltered text format. **Today there is none:** `config/sync` has only `plain_text`, `canvas_html_block` and `canvas_html_inline`, and the last two use `filter_html`. **Constraint, confirmed by the user (D2.11): the site never gets an unfiltered format such as Full HTML.** A dynamic test (send `components.0.<prop>.format` and `components.00.<prop>.value`, then preview and publish) runs once a second language (step 3) and a rich-text component (step 7) exist. Its result is recorded here. |
| Medium | **No translate-only role is possible.** Every endpoint checks only `translate canvas content` plus entity `update` access, which for Canvas pages means `edit canvas_page` (Canvas `PageAccessControlHandler`). Content Translation's permissions and translation access are never consulted, and access isn't per language. | A translator who can use Canvas Translate can also edit source-language pages in the Canvas editor, and can publish into every language. This conflicts with spec section 5's `insa_translator` role ("translations only, no source edits"). **Accepted as a limitation of the prototype (D2.10).** |
| Low | Approval is advisory: publish never checks the approval store, the same user can approve and publish, and publishing marks the translation published even when the source page isn't. | Editorial control comes from roles and content moderation, not from Canvas Translate's approval step. |
| Low | Config translation accepts any `component_tree.<anything>` key and skips the format lock. It needs `administer content templates` or `administer page template`. | Only administrator-level roles can reach it. Those permissions stay with `administrator`; the role design in step 12 checks this. |
| Low | Rich text in a format without HTML restrictions is shown unfiltered in the extension, and Canvas embeds extensions in a same-origin iframe. | Covered by the no-unfiltered-format constraint above. |
| Low | It replaces Canvas's `ApiLayoutController` service through a decorator that matches the 5 public methods of Canvas 1.13.0. | **Any Canvas update must re-check this decorator** before it's committed. |
| Low | It changes other modules' data: a post-update rewrites Canvas page-variant UUIDs, it writes page-variant language overrides, and it sets `content_translation_outdated` on every source-page save. On uninstall, the key-value collections `canvas_translate.drafts` and `canvas_translate.approvals` stay behind. | Run its updates only deliberately. Uninstalling needs a manual cleanup of those two collections. |
| Info | Publishing a config translation writes `canvas_translate.baseline.*` config entities and `language.<langcode>` overrides into active configuration. | They must be exported to `config/sync` like any other config change (CLAUDE.md). |
| Info | The bundled `canvas_translate_ai` submodule would send page text to an external AI provider. | Not enabled, and not to be enabled. |

- **Not reviewed:**
  - the npm libraries inside the bundle (React, Radix, react-router); no reproducible build was run
  - Canvas internals beyond the points cited above
  - performance and denial of service (unbounded draft and batch sizes)

### D2.2 Installed versions

| Package | Version | Constraint | Enabled |
| --- | --- | --- | --- |
| `drupal/canvas` | 1.13.0 | `^1.2` | Yes, plus theme `canvas_stark`, which Canvas installs for its editor routes |
| `drupal/canvas_translate` | 1.0.0-beta1 | `1.0.0-beta1` | Yes |
| `drupal/pathauto` | 1.16.0 | `^1.16` | Yes |
| `drupal/token` | 1.18.0 | via Pathauto | Yes |
| `drupal/ctools` | 4.1.2 | via Pathauto's `composer.json` | No, the Pathauto module doesn't depend on it |

All core modules named in spec section 1A are enabled. `docs/MODULES.md` lists them, with the dependencies they pulled in.

### D2.3 VERIFY: content templates and global regions (spec 1A): supported

Checked against the installed Canvas 1.13.0 code. Rendering is proven in step 10.

- **Content templates:** config entity `content_template`, one per entity type, bundle and view mode. An entity type qualifies when it defines `field_ui_base_route`, is stored, and has no component tree of its own (`ContentTemplateRepository::isSupportedEntityType()`). `node` defines `entity.node_type.edit_form`, so nodes qualify **without the Field UI module**, which isn't in spec section 1A. Canvas has its own template routes (`/admin/structure/content-template/{id}` and its template API), so the fallback Twig template from spec 1A is not needed. `docs/config-management.md` still says a template UI is "still to be built". The code is newer than that doc.
- **Global regions:** config entity `page_region`, one per theme region except `content`. Once a theme has an enabled Canvas page region, Canvas renders that theme's regions instead of the block layout. A page region applies on every route; per-route visibility doesn't exist yet. That's fine here, because the header and footer are site-wide.

### D2.4 VERIFY: prop schemas Canvas accepts (spec 4): preliminary, final in step 7

From `JsonSchemaType::computeStorablePropShape()`, `PropShape::isPlainOrRichProse()`, `ComponentMetadataRequirementsChecker` and `docs/components.md`:

- **Every SDC needs:** a schema; a `title` on each prop and slot; an `example` on each required prop (the first one becomes the default); and only props whose shape maps to a field type.
- **Supported shapes:**
  - plain strings, and multi-line strings with `pattern: '(.|\r?\n)*'`
  - HTML (`contentMediaType: text/html` with `x-formatting-context: block` or `inline`, edited in CKEditor 5)
  - string, integer and number `enum`s
  - integers and numbers, with optional `minimum`/`maximum`
  - booleans
  - URIs (`format: uri` or `uri-reference`)
  - the well-known objects `json-schema-definitions://canvas.module/image`, `video` and `document` (with `media_library`, images are picked from the media library)
  - date ranges
  - content entity references (`x-allowed-entity-type-id`)
  - arrays whose `items` are one of these shapes, with `maxItems` ≥ 2 and no `minItems` > 1
- **Not supported: objects other than the well-known ones.** The spec's `breadcrumb` prop `items` (an array of label/URL objects) can't be a Canvas prop in that shape. Spec section 4 allows adapting shapes, and step 7 records how.
- **Translation follows the shape.** There's no per-prop translatable flag: only prose shapes (plain, multi-line and HTML strings) are translated. **A `maxLength` on a string makes it untranslatable**, so text props must not use `maxLength`. That's how spec section 5's "mark only text props as translatable" works out here.

### D2.5 VERIFY: mapping props to fields of a referenced entity (spec 4, item 3): supported in the data model, confirmed in step 10

`ReferenceFieldPropExpression` follows an entity reference into fields of the referenced entity (the `↝` notation in `docs/shape-matching.md`), so a service template can read `field_counselling_point` → `field_phone`. Step 10 confirms whether the Canvas UI offers that mapping, or whether we write it in the template config. The computed-field or block-plugin fallback from spec section 4 isn't expected to be needed.

### D2.6 VERIFY: permission names (spec 5) and a conflict to resolve before step 12

Permission machine names in the installed versions:

| Module | Permissions |
| --- | --- |
| `canvas` | `create canvas_page`, `edit canvas_page`, `delete canvas_page`, `publish auto-saves`, `administer content templates`, `administer page template`, `administer components`, `administer patterns`, `administer folders`, `administer brand kit`, `administer code components` (restricted: allows running JavaScript) |
| `canvas_translate` | `translate canvas content` (**restricted**) |
| `content_translation` | `create content translations`, `update content translations`, `delete content translations`, `translate any entity`, `translate editable entities`, `administer content translation` |
| `config_translation` | `translate configuration` (**restricted**) |
| `content_moderation` | `view any unpublished content`, `view latest version` (per-workflow transition permissions appear once the `editorial` workflow exists, in step 5) |
| `pathauto` | `administer pathauto`, `bulk update aliases`, `bulk delete aliases`, `notify of path changes` |

**Conflict for step 12: resolved in D2.9 and D2.10.** Spec section 5 says the evaluator role must not hold any permission marked restricted. Annex 7, 5.3 requires evaluators to add and edit translations, and spec section 5 meets that with Canvas Translate. Translating Canvas content needs `translate canvas content`, and translating the Canvas global regions and templates through config translation needs `translate configuration`. Both are restricted. The module gives no reason for its flag. Node translations use non-restricted `content_translation` permissions. Annex 7 is the acceptance authority, so this needs a decision before step 12: grant these two permissions and document why, or limit evaluator translation to nodes. The code review (D2.1a) adds a second conflict: Canvas Translate can't support a translate-only role, so spec section 5's `insa_translator` ("translations only, no source edits") can't be built as specified for Canvas pages.

### D2.7 VERIFY: default content export (spec 7): preliminary, round trip in step 13

Drupal 11.4 core has `content:export` and `recipe:apply`. In 11.4, `core/scripts/drupal` is deprecated in favour of `vendor/bin/dr`, so step 13 uses `vendor/bin/dr`. Canvas subscribes to core's content export and import events (`DefaultContentSubscriber`) to carry component trees and the entities their inputs reference. Exporting an empty test Canvas page worked. Exporting and re-importing a page with components is tested in step 13.

### D2.8 Done criterion: the Canvas editor opens on a test page

- **Method:** created a throwaway Canvas page and logged in as admin with a one-time link. Opened `/page/1` and `/canvas/editor/canvas_page/1` in headless Chrome, driven by Playwright from a scratch script outside the repository.
- **Result:**
  - The page and the editor both returned 200, and the editor title was "Drupal Canvas".
  - The preview iframe rendered the page, and the editor showed its page-data panel and publish state.
  - No HTTP errors from the site's own assets.
  - Three console messages from the Canvas UI (`<svg> attribute width: Expected length, "auto"`) don't affect use.
  - The one 404 is the browser's automatic `/favicon.ico` request, because the editor page declares no favicon. Theme `insa` adds one in step 6.
- **Cleanup:** the test page was removed by reinstalling from configuration. `ddev insa-install` then reported no configuration differences.

### D2.9 Evaluator gets `translate canvas content` and `translate configuration` (user decision, 2026-11-26; resolves part 1 of D2.6)

- **Decision:** Role `insa_evaluator` gets both permissions, even though Drupal marks them restricted. Every other restricted permission stays denied.
- **Reason:**
  - Annex 7, 5.3 requires the evaluator account to "add and edit translations" (*tõlkeid lisada ja muuta*) and "manage reusable components" (*korduvkasutatavaid komponente hallata*).
  - The home page is Canvas content, and the global regions and content templates are Canvas configuration. Translating them needs these two permissions.
  - Annex 7, 5.3 makes one exception to the capabilities it lists: the test environment "need not" give access to operations that could damage the environment or server, and such restrictions must be documented (*"Turvalisuse tagamiseks ei pea avalikus testkeskkonnas võimaldama hankijale juurdepääsu toimingutele, mis võimaldavad keskkonna või serveri kahjustamist. Sellised piirangud tuleb dokumentatsioonis kirjeldada."*).
  - These two permissions change translated content and configuration text, not code, installed modules, accounts or server state.
- **Limit of that statement:** per D2.1a, a crafted Canvas Translate request could change more than the text of a component input in one language. The site has no unfiltered text format (D2.11), so this can't add script.
- **Enforcement:**
  - `EvaluatorAccessTest` (step 12) asserts that `insa_evaluator` holds no restricted permission other than these two.
  - The test must also deny `administer modules` explicitly, because core doesn't mark it restricted.
  - The `config` module isn't enabled (it's not in spec section 1A), so `/admin/config/development/configuration` returns 404 rather than the 403 that spec section 5 expects. The test asserts that the route is not accessible.
- **Documented for evaluators** in `docs/EVALUATOR-GUIDE.md`, "What this account cannot do, and why".

### D2.10 Translator role: "no source edits" isn't enforced for Canvas content (user decision, 2026-11-26; resolves part 2 of D2.6)

- **Decision:** The limitation is accepted.
  - **Nodes:** `insa_translator` gets Content Translation permissions only, so it can create and edit translations but not the source.
  - **Canvas pages:** it gets what Canvas Translate requires, `translate canvas content` and `edit canvas_page`.
- **Consequence:** In this prototype, spec section 5's "no source edits" is **not technically enforced for Canvas content**. A translator can edit source-language Canvas pages in the Canvas editor, and can publish translations into every language (D2.1a).
- **Open for step 12:** per the code review, Canvas Translate's config translation endpoints (global regions and templates) check `administer content templates` or `administer page template`. Step 12 decides whether `insa_translator` gets those or leaves config translation to `insa_publisher` and the evaluator.
- **Decided in step 12 (D12.2):** translators don't translate Canvas configuration.

### D2.11 No unfiltered text format (user decision, 2026-11-26)

- **Decision:** The site never gets a text format without HTML filtering, such as Full HTML. This mitigates the two rich-text findings in D2.1a.
- **Node fields:** rich text uses `basic_html` (spec section 3). The minimal profile doesn't ship `basic_html`, so step 5 creates it with `filter_html` enabled.
- **Canvas props:** HTML props use the formats Canvas installs and enforces, `canvas_html_block` (allows `<strong> <em> <u> <a href> <p> <br> <ul> <ol> <li>`) and `canvas_html_inline` (allows `<strong> <em> <u> <a href>`). Both have `filter_html` enabled.
- **Proposed check, not yet built:** a test that fails if any enabled text format lacks `filter_html`, added with the step 12 or step 14 tests.

### D2.12 Playwright runs inside DDEV (user decision, 2026-11-26)

- **Decision:** Playwright and axe run in the DDEV web container, which has Node 24. They don't run on the host, which has Node 18.19 (Playwright needs 20 or later).
- The Node 20 binary from the KDE snap runtime, used once for the D2.8 check, isn't used again.
- The browser installation inside the container is set up when it's first needed: step 6, "empty pages pass axe".

## Step 3: Languages, negotiation, interface translations and language switcher (2026-11-26)

### D3.1 Languages and URL prefixes

- **Languages:** Estonian `et` (site default), English `en`, Russian `ru`, in that order.
- **URL prefixes:** `et`, `en` and `ru`. The default language also has a prefix, so every language has an explicit URL.
- **Names:** the language labels are the native names, "Eesti", "English" and "Русский" (spec section 5).
  - Drupal's own translation of "Estonian" is "Eesti keel", so the Estonian label and its Estonian override are set to "Eesti" explicitly.
  - In the admin UI, each language name appears translated into the current interface language, for example "Inglise keel" in Estonian.
- **Created with:** `drush language:add et,ru --skip-translations`, then the configuration API. Everything is exported.

### D3.2 VERIFY: language negotiation (spec section 2): passed

- **Settings:** interface language is detected from the URL prefix first, then falls back to the selected language (the site default). Content language follows the interface language.
- **Result (curl inside the web container; each response checked for status code and `<html lang>`, so a 3xx would have shown):**

| Path | Status | `<html lang>` |
| --- | --- | --- |
| `/` | 200 | `et` |
| `/et` | 200 | `et` |
| `/en` | 200 | `en` |
| `/ru` | 200 | `ru` |
| `/et/user/login` | 200 | `et` |
| `/ru/user/login` | 200 | `ru` |
| `/xx` (unknown prefix) | 404 | `et` |

- **Estonian at `/`:** served without a redirect. Links on the site carry the `/et` prefix.

### D3.3 Interface translations, and why `config/sync` holds Estonian base config

- **Import:** `ddev insa-install` now runs `drush locale:check` and `drush locale:update` after installing (spec sections 5 and 7). These import the Estonian and Russian translations for core, Canvas, Canvas Translate, Pathauto and Token from ftp.drupal.org: about 6,400 Estonian and 10,700 Russian strings. The login page title, for example, is "Sisene" in Estonian and "Войти" in Russian.
- **Effect on configuration:** with Estonian as default, core's install converts shipped configuration to the default language. Base config gets `langcode: et` and Estonian values. The English originals are kept as `language.en` overrides, and Russian as `language.ru` overrides. That's how core runs a site whose default language isn't English.
- **What was exported:** `config/sync` therefore holds this post-install state: Estonian base config plus `language/en`, `language/et` and `language/ru` override collections.
- **Proof:** two consecutive fresh runs of `ddev insa-install` (install plus translation import) ended with `drush config:status` reporting no differences. So did a third run after the label change in D3.1.

### D3.4 Interface translations come from committed files (user decision, 2026-11-26)

- **The problem:** drupal.org regenerates the translation files even for old releases. On 2026-11-26, `drupal-10.0.0.et.po` (a 2022 release) had a last-modified date of 21 November 2026. With translations downloaded at install time:
  - a later fresh install could import different strings into the translated shipped configuration
  - `config:status` would then no longer be clean, and the CI `install` job would fail without any change in the repository
  - every install would need network access to ftp.drupal.org
- **Decision:** the translation files for exactly the installed releases are committed in `translations/` at the repository root, and Locale reads only those files.
  - `locale.settings` sets `translation.use_source: local`.
  - `settings.php` sets `$settings['locale_translation_path']` to `<repository>/translations`. Drupal 11.4 deprecated the `translation.path` config key in favour of this setting.
  - `ddev insa-install` still runs `drush locale:check` and `drush locale:update`, as spec sections 5 and 7 say.
  - Spec section 7's repository layout and the README now list `translations/`.
- **Why (Annex 7, 5.5):** the authority must be able to start the sample work on its own, locally, from the source code, and set it up from the guide without further help from the bidder (*"Hankijal peab olema võimalik lahendus juhendi alusel üles seada ilma pakkuja täiendava sekkumiseta."*). With the files in the repository, the Drupal install step gives the same result every time and needs no network. (`composer install` on a clean machine still downloads packages.)
- **Files (2.8 MB):** `drupal-11.4.14`, `canvas-1.13.0`, `canvas_translate-1.0.0-beta1`, `pathauto-8.x-1.16` and `token-8.x-1.18`, each in `.et.po` and `.ru.po`.
- **Proof:** with `ftp.drupal.org` and `localize.drupal.org` blocked inside the web container, a fresh `ddev insa-install`:
  - imported the same 6,424 Estonian and 10,671 Russian strings as the online install
  - made no remote requests: the only URL in its log is the local one-time login link
  - ended with `config:status` reporting no differences
- **Refreshing:** whenever a core or module version changes, download the new release files from `https://ftp.drupal.org/files/translations/all/<project>/<project>-<version>.<langcode>.po` into `translations/`, delete the old ones, reinstall, and export any configuration translation changes.
- **Licence (to confirm in step 15):** the file headers name the Estonian and Russian translation teams as copyright holders but state no licence. `docs/LICENCES.md` will record the licence from a drupal.org source.

### D3.5 Canvas writes component labels in the active language

When Canvas regenerates its `canvas.component.*` config entities during install, it writes block component labels in the interface language active at that moment, which is Estonian. Those entities keep `langcode: en`. For example, `canvas.component.block.local_actions_block` gets the label "Peamised administraatori toimingud".

The result is deterministic (D3.3's fresh installs are clean), but the label and its langcode don't match. Steps 7 and 10 check how SDC names appear in the Canvas library in each language.

### D3.6 Language switcher

- **Placement:** core's language switcher block is placed as `insa_language_switcher` in Stark's `header` region. This is temporary: step 10 moves the switcher into the Canvas global header (`site-header`, `language` slot), and Stark is replaced in step 6.
- **Verified from each language's page:**
  - the switcher shows three links: Eesti, English and Русский
  - each link leads to a 200 page with the matching `<html lang>`
  - the current language's link has `aria-current="page"`, and every link has `hreflang`
- **Follow-up for step 6:** core doesn't put a `lang` attribute on the links, which spec section 5 requires. Theme `insa` adds it, for example in a `links__language_block` preprocess.
- Interface strings for theme `insa` and the custom modules get their own `.po` files from step 6 on.

### D3.7 Known limitation: the Canvas editor is mostly in English for Estonian editors (user decision, 2026-11-26)

- **What:** upstream Canvas has few Estonian interface translations. Its Estonian file for 1.13.0 is 3.5 KB, against 6.9 KB for Russian, so most of the Canvas editor shows in English when the interface language is Estonian.
- **Decision:** accepted as a known limitation of upstream Canvas translations. Translating Canvas's editor UI is outside the scope of the prototype.
- **Unaffected:** site content, the public pages, and the Drupal admin screens that core translations cover.
- **Documented for evaluators** in `docs/EVALUATOR-GUIDE.md`, "Known limitations".

### D3.8 Canvas pages made translatable (completes step 3)

- **Found in step 4:** the status report showed an error from Canvas Translate's requirement check: "Translation is not enabled for Canvas pages." The error had existed since Canvas Translate was enabled in step 2, and step 3 didn't check the status report. While it lasts, Canvas Translate hides its page-translation workspace.
- **Fix, following the Canvas "Translations" guide:**
  - Content translation is enabled for the Canvas `Page` entity type, with the site default (Estonian) as source language and translation forms hiding the non-translated fields (`language.content_settings.canvas_page.canvas_page`).
  - The `components` field was already translatable through the override Canvas ships, as were title, description, path and image.
- **Check:** after a fresh `ddev insa-install`, the status report has no errors and `config:status` is clean.
- **Process change:** from step 4 on, the end-of-step checks include the status report (`drush core:requirements --severity=2` must return nothing).

## Step 4: Vocabularies with stable keys and seed terms (2026-11-26)

### D4.1 Configuration is written in Estonian and translated into English and Russian

- **Decision:** new configuration (vocabulary names and descriptions, field labels and help texts, allowed-value labels) is created with `langcode: et` and Estonian text. English and Russian are added as configuration translations (`config/sync/language/en` and `language/ru`).
- **Reason:** Estonian is the site default, and since D3.3 shipped configuration is Estonian with English and Russian overrides. Writing new configuration the same way keeps one source language across the site's configuration, so the translation UIs show Estonian as the source everywhere.
- **Draft status:** the Estonian, English and Russian configuration strings are AI drafts for native-speaker review (spec section 3, CLAUDE.md). UI strings in code stay English (CLAUDE.md).
- **Note:** Locale ignores these translations, because Locale only manages configuration that extensions ship. They live only in `config/sync`.

### D4.2 Vocabularies and fields

| Vocabulary | Estonian / English / Russian name | Extra fields |
| --- | --- | --- |
| `life_situation` | Elusündmus / Life situation / Жизненная ситуация | `field_card_description`, `field_icon` |
| `target_group` | Sihtrühm / Target group / Целевая группа | — |
| `language_level` | Keeletase / Language level / Уровень языка | — |
| `service_format` | Teenuse vorm / Service format / Формат услуги | — |
| `city` | Linn / City / Город | — |

- **`field_key`:**
  - One field storage shared by all five vocabularies: `string`, at most 64 characters, ASCII, case-sensitive.
  - Required. Not translatable, so one value is shared by all languages.
  - The help text tells editors to use only lowercase letters, digits and underscores, and never to change it.
- **`field_card_description`** (`life_situation` only): `string`, at most 120 characters, translatable, required.
- **`field_icon`** (`life_situation` only): `list_string`, not translatable, required. The values are the icon names `suitcase`, `book`, `house`, `globe` and `people`, with labels translated in all three languages.
- **Translation settings:**
  - All five vocabularies are translatable, with the site default as source language and the language not changeable per term.
  - Translation forms hide the fields that aren't translated, so translators can't change a key.
  - Term names and descriptions are translatable.
- **Displays:**
  - The edit form follows the order editors think in: name, key, card text, icon, description, then publishing status.
  - The URL alias widget is removed, because terms don't get their own pages in this design.
  - The view display shows only the description; keys and icons are for code and the home page cards.

### D4.3 Seed terms

- **26 terms** with the spec's keys:
  - `life_situation`: 5
  - `target_group`: 5
  - `language_level`: 5
  - `service_format`: 5
  - `city`: 6
- **Translations:** every term has Estonian, English and Russian names, and the translations record Estonian as their source.
- **Source of the strings:**
  - **From spec section 3, verbatim:** the five life situation names in all three languages, and the level codes A1–C1.
  - **Drafted here:** the names of target groups, service formats and cities, and the five card descriptions. The card descriptions are checked against the 120-character limit when the terms are created.
  - All drafted strings are AI drafts, and the spec requires native-speaker review of every string before submission (spec sections 3 and 7, `docs/AI-USE.md`).
- **Icons:** the life situations use `suitcase` (arrived), `book` (learning), `house` (returning), `globe` (abroad) and `people` (take part). **Theme `insa` (step 6) must provide these five icons.**

### D4.4 Seed terms live in the site recipe from step 4

- **Decision:** `recipes/insa_site` is created now, earlier than step 13, with only the 26 terms in `content/taxonomy_term/`.
  - They are exported with core's exporter (`vendor/bin/dr content:export taxonomy_term --bundle=…`), translations included.
  - `ddev insa-install` applies the recipe with `drush recipe:apply` right after the site install, in the order spec section 7 gives.
- **Reason:** terms are content, so a fresh install would lose them unless the repository carries them (CLAUDE.md: reproducible with `ddev insa-install`). The recipe is the place spec section 7 names for content. Step 13 adds the rest of the sample content to the same recipe.
- **Check:** after a fresh `ddev insa-install`:
  - all 26 terms exist with their keys and all three languages
  - their UUIDs match the recipe files
  - `config:status` is clean and the status report has no errors

### D4.5 Follow-ups from step 4

- **Unique, well-formed keys:** configuration can't enforce that `field_key` is unique within a vocabulary, or that it uses only lowercase letters, digits and underscores. Core doesn't persist field constraints in configuration. Step 9 adds both constraints in `insa_core`, with a kernel test.
- **Icons:** theme `insa` (step 6) provides `suitcase`, `book`, `house`, `globe` and `people` in its icon sprite.

### D4.6 "Elusündmus", not "Elusituatsioon" (user decision, 2026-11-26)

- **Decision:** the Estonian name of vocabulary `life_situation` is "Elusündmus", and every Estonian UI text for this concept uses "elusündmus" (field labels from step 5 on). The machine name `life_situation` stays.
- **Reason:** Annex 7, section 2 defines a service-based solution by it: services are presented "eelkõige kasutaja vajadustest, eesmärkidest või elusündmustest" (above all from the user's needs, goals or life events). It is also the standard Estonian e-government term.
- **English and Russian:** unchanged, "Life situation" and "Жизненная ситуация". Their review is part of the native-speaker review (spec section 7).

## Step 5: Node types, fields, editorial workflow (2026-11-26)

### D5.1 Text format `basic_html`

- **Why it's created here:** the minimal profile has no `basic_html`, and spec section 3 requires it for all text fields.
- **Filtering:** `filter_html` allows only `<br> <p> <h2> <h3> <h4> <strong> <em> <a href> <ul> <ol> <li> <blockquote>`.
- **Editor:** CKEditor 5, with a toolbar of headings (levels 2–4), bold, italic, link, bulleted and numbered lists, and quotes. There's no source editing and no image upload. Images come through the media field.
- **Validation:** the editor configuration passed CKEditor 5's own validation, which checks that the toolbar and the allowed tags match, before it was saved.
- **Every rich-text field** (`field_audience_text`, `field_benefit_text`, `field_details`, `body`) allows only `basic_html`, so editors can't pick another format (D2.11).
- **Name:** "Lihtne HTML", Drupal's community translation of "Basic HTML". English and Russian are config translations.

### D5.2 Media type `image`

- **Created here** because `field_image` needs it, and the minimal profile has none.
- **Source field `field_media_image`:**
  - accepts PNG, JPEG and WebP, up to 5 MB
  - alternative text is required, and there is no title attribute
- **Translation:**
  - media items are translatable
  - the image file is shared across languages, while alt text is translated per language (content translation's sync setting)
  - the source language is Estonian, matching spec section 7's "Estonian alt text"
- **Displays:** Media Library form and view displays mirror core's standard profile, using the existing `thumbnail` and `media_library` image styles.

### D5.3 Node types and fields

The four node types and their fields follow the tables in spec section 3: field names, types, cardinality, required flags and translatability.

- **All node types:**
  - Translatable, with Estonian (site default) as source. Translation forms hide the fields that are shared across languages.
  - New revisions are on, and the author and date are not shown.
  - Content can't be placed in menus from the node form; the main menu is managed separately (spec section 2).
- **Labels:**
  - Each node type has its own title label, for example "Teenuse nimi" (service name).
  - The service form's field labels state the four fixed questions: "Kellele see on mõeldud?", "Mida sa saad?", "Hind", and "Mida teha nüüd?" for the three next-step fields.
- **Shared storages:** where the spec reuses a field name, the storage is shared: `field_summary`, `field_target_group`, `field_city`, `field_image`. That has two consequences, both enforced in step 9:
  - `field_city` is single-value for events in the spec but unlimited for services and counselling points. Storage cardinality can't differ per content type, so the storage is unlimited, the event's help text says "one city", and `insa_core` adds a constraint.
  - The services' summary limit of 300 characters can't be set on a `string_long` field, which has no maximum length. The help text states the limit, and `insa_core` adds a length constraint for services.
- **Next-step link:** `field_next_step_url` accepts internal and external links and has no link text of its own, because `field_next_step_label` holds the button text. Registration and booking links work the same way.
- **News `body`:** `text_long` in `basic_html`. It's not core's `text_with_summary`, because news has its own `field_summary`.
- **Widgets:**
  - vocabularies: checkboxes (5–6 terms each)
  - counselling point: a select list
  - image: the Media Library
  - list fields: checkboxes or a select list
  - long texts: text areas
- **View displays:** an interim field list, until step 10 renders services, counselling points and events through Canvas content templates.

### D5.4 Form order instead of form groups

- **Order:** spec step 5 asks for form displays "grouped in the order editors think". The service form runs: name → summary → the four questions (who it's for, what you get, cost, what to do now: button text, link, type) → more details → tagging (life situation, target group, language level, format, city, counselling point, image, featured) → translation, moderation state, URL alias and authoring information.
- **No group boxes:** core has no field groups for forms, and `field_group` isn't in the module list of spec section 1A. The grouping is therefore by order and question-style labels only. If visible group headings are wanted, `insa_core` can add them with a form alter in step 9.

### D5.5 Workflow `editorial`

| State | Estonian / English / Russian | Published | Default revision |
| --- | --- | --- | --- |
| `draft` | Mustand / Draft / Черновик | No | No |
| `needs_review` | Ootab ülevaatust / Needs review / На проверке | No | No |
| `published` | Avaldatud / Published / Опубликовано | Yes | Yes |
| `archived` | Arhiveeritud / Archived / В архиве | No | Yes |

| Transition | From → to | Role in step 12 (spec section 5) |
| --- | --- | --- |
| `create_new_draft` | draft, published → draft | Editor |
| `submit_for_review` | draft, needs review → needs review | Editor |
| `send_back` | needs review → draft | Publisher |
| `publish` | needs review, published → published | Publisher |
| `archive` | published → archived | Publisher |
| `restore` | archived → draft | Publisher |

- **Scope:** the workflow applies to all four node types, and new content starts as a draft.
- **Editing published content:** this creates a draft (`create_new_draft`) and leaves the published version live until the new one is published.

### D5.6 Pathauto patterns per language (spec section 2)

- **Patterns:** nine patterns, one per content type and language:
  - services: `teenused`, `services` and `uslugi`
  - events: `sundmused`, `events` and `sobytiya`
  - counselling points: `noustamine`, `counselling` and `konsultatsii`
  - each is followed by `/[node:title]`
  - machine names are `insa_<type>_<langcode>`
- **Transliteration:** Pathauto's transliteration stays on, so Cyrillic titles become Latin.
- **Why in step 5:** the spec's build plan doesn't assign Pathauto patterns to a step. They belong to the node types, and they must exist before the sample content arrives in step 13.

### D5.7 Done criterion: an editor can create a service

- **Method:** a throwaway form client, kept outside the repository, submitted the real node forms over HTTP the way a browser without JavaScript does. It logged in as the administrator, because the editor roles arrive in step 12, which repeats the check with `insa_editor`. It ran three steps:
  1. Created a counselling point: saved as a draft at `/et/noustamine/testnoustamine-samm-5`.
  2. Created a service with every required field and the counselling point, submitted for review: saved at `/et/teenused/testteenus-samm-5`.
  3. Added a Russian translation of the service through the translation form: saved at `/ru/uslugi/testovaya-usluga-shag-5`.
- **Stored values checked:**
  - the service is in "needs review" and unpublished
  - its rich text is in `basic_html`
  - terms resolve to the right keys (`learning`, `resident_other_language`, `a2`, `evening`, `tartu`)
  - the counselling point is linked
  - the Russian translation has its own cost text and records Estonian as its source
- **Form order:** checked in the rendered form (D5.4).
- **Cleanup:** the test content was removed by a fresh `ddev insa-install`. Afterwards `config:status` was clean and the status report had no errors.

### D5.8 Follow-ups from step 5

- **Step 9 (`insa_core` constraints, with kernel tests):**
  - services' `field_summary` at most 300 characters
  - events' `field_city` single-valued
  - unique, well-formed term keys (D4.5)
- **Step 12:**
  - grant the workflow transitions per role as in D5.5
  - grant `use text format basic_html` to the editorial roles
  - repeat the service-creation check as `insa_editor`

### D5.9 Visible group headings on the service form (user decision, 2026-11-26; resolves D5.4)

- **Decision:** `insa_core` (step 9) adds visible group headings to the service form with a form alter. No new module is added.
- **Reason:** Annex 7, section 5.1 evaluates how usable the administration interface is.
- **Groups decided by the user:**
  - **Põhiinfo:** title, summary, image
  - **Neli küsimust:** the four question fields
  - **Järgmine samm:** next-step fields, counselling point
  - **Liigitus:** taxonomy fields and "featured"
- **Open detail for step 9:** spec section 2's fourth question, "what to do now", is the next-step fields, which go in **Järgmine samm**. That leaves three fields in **Neli küsimust** (who it's for, what you get, cost). `field_details` isn't assigned to a group. Step 9 asks the user before implementing.
- **Form order:** the image moves up into Põhiinfo, so the form order changes with the groups in step 9.

## Step 6: Theme `insa` (2026-11-26)

### D6.1 TEDI is open, so the tokens are TEDI's real values

- **Research (2026-11-26):**
  - TEDI (*Terve Eesti Disainisüsteem*, from TEHIK) publishes its core, React, Angular and Vue packages and repositories under the **MIT licence** ([TEDI-Design-System on GitHub](https://github.com/TEDI-Design-System), npm `@tedi-design-system/*`).
  - `@tedi-design-system/core` 6.14.0 ships `tokens.json`, generated from TEDI's Figma, plus SCSS.
  - It also bundles **Roboto 2.137** and **Material Symbols**, both under **Apache 2.0** (the package's `NOTICE.md`).
  - Per a February 2026 agency letter (not on an official host), TEDI is open to all Estonian state agencies.
- **Decision:**
  - `css/tokens.css` uses TEDI Core 6.14.0's values. Each token names its TEDI source, and TEDI's MIT notice is kept in `css/TEDI-LICENSE.txt`.
  - Fonts are TEDI's Roboto files, self-hosted.
  - Icons are a Material Symbols subset as an inline SVG sprite.
  - `docs/DESIGN.md` lists every value with its source and its contrast check.
- **Licence note:** Apache 2.0 is compatible with GPL-2.0-or-later through GPL version 3. The fonts and icons are separate asset files. If strict GPLv2 compatibility were required, the alternatives would be Roboto 3.x (SIL OFL 1.1) and an MIT-licensed icon set.

### D6.2 Theme structure

- **Base theme:** `base theme: false`, so there's no Classy or Stable (spec section 6).
- **Regions:** `header`, `highlighted` (status messages), `content`, `footer`.
- **Templates** cover only the page frame:
  - `html.html.twig`: the skip link as the first focusable element, plus the icon sprite
  - `page.html.twig`: header, main with `id="main-content"`, and a footer only when it has content
  - `region.html.twig`: adds a class per region
- **CSS:** `tokens.css`, `fonts.css`, `base.css` and `layout.css`. They use only the tokens and logical properties. The only literals left are the 1 px values of the visually-hidden technique.
- **`insa.theme`** adds a `lang` attribute to every language switcher link, which completes the D3.6 follow-up. Core sets only `hreflang`.
- **Breakpoints:** `insa.breakpoints.yml` defines sm 0, md 48rem and lg 75rem (spec section 6).
- **Default and admin themes:**
  - `insa` is the default theme.
  - **Claro**, core's admin theme, is the administration theme, including on node edit forms (`node.settings: use_admin_theme`). That keeps admin screens usable now that the default theme is `insa` (Annex 7, 3.9 and 5.1).
  - Stark is uninstalled, together with its block placements.
- **Blocks in `insa`:**
  - `header`: site name (`insa_branding`, text only, no logo) and `insa_language_switcher`. Both are temporary until the Canvas global header in step 10.
  - `highlighted`: messages.
  - `content`: page title, tabs and the main content, in that order.
  - The admin and tools menus that Drupal copied from Stark were removed.

### D6.3 Playwright and axe run inside DDEV (implements D2.12)

- **Image:** `.ddev/web-build/Dockerfile.playwright` installs Playwright 1.65.0's Chromium and its system libraries into the DDEV web image, under `/opt/ms-playwright` (`PLAYWRIGHT_BROWSERS_PATH`).
- **Test package:** `tests/playwright` pins `@playwright/test` 1.65.0 (Apache 2.0) and `@axe-core/playwright` 4.14.0 (MPL 2.0) exactly, with a lockfile. Both versions were more than two weeks old when chosen. They are development tools and are not part of the site.
- **Running the tests:** `ddev exec -d /var/www/html/tests/playwright npx playwright test`. CLAUDE.md's `npx playwright test` now runs inside the container.
- **CI:** the `install` job now also checks the status report and runs the Playwright suite after `ddev insa-install`.

### D6.4 Done criterion: empty pages pass axe

- **Pages:** the front page (core's login form until step 11), a 404 page and the password reset form, in Estonian, English and Russian.
- **Rules:** axe with the tags `wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa` and `wcag22aa`. That's spec section 6's set plus `wcag21a`, which is stricter.
- **Result:** **0 violations on all 9 pages.** The same tests also checked, on each page:
  - `html lang`
  - exactly one `h1`
  - one header and one main landmark
- **Separate checks:**
  - the skip link is the first focus stop and moves focus to main
  - the focus outline is at least 2 px
  - each switcher link has the matching `lang`
- **Final run:** **12 of 12 passed**, after a fresh `ddev insa-install`.
- **Visual check:** screenshots at 375 px and 1440 px show no horizontal scrolling. Roboto renders Cyrillic and Estonian.
- **Observation:** core's login form autofocuses the username field, so on that page focus starts there instead of at the skip link. The keyboard tests therefore use the 404 page. The front page becomes the Canvas home page in step 11.

### D6.5 Quality tools now cover custom PHP

- **PHPStan guard removed:** the guard from D1.8 is gone from CI, now that `insa.theme` exists. PHPStan level 6 reports no errors.
- **Hook parameter types:** Drupal's coding standard forbids `@param` on hook implementations, while PHPStan level 6 needs the array value type. `@phpstan-param` satisfies both without suppressing either tool.
- **Licence texts:** PHPCS skips third-party licence files (`*LICENSE*`), so they stay verbatim.

### D6.6 Configuration after installing Claro

- **What happened:** as in D3.3, a fresh install creates English and Russian translations for Claro's shipped block configuration. Installing Claro on the running site hadn't produced them.
- **Fix:** they were exported from a fresh install.
- **Check:** a second fresh install ended with no configuration differences and a status report with no errors.

### D6.7 Follow-ups and corrections

- **D2.8 favicon:** D2.8 said theme `insa` would add a favicon. It doesn't, because no INSA brand assets exist (`docs/DESIGN.md`, "Not yet designed"). The `/favicon.ico` 404 remains cosmetic.
- **D4.5 icons:** the five life situation icons are in the sprite (`suitcase`, `book`, `house`, `globe`, `people`).
- **Admin navigation (for step 12):** the minimal profile has no admin toolbar. Claro works, but admin pages have no menu bar. Core's `navigation` module, which Drupal CMS uses, or `toolbar` would fix that. Neither is in spec section 1A, so adding one needs a reason in `docs/MODULES.md` and the user's agreement. To be decided with the roles in step 12.

## Decisions after step 6 (2026-11-26)

### D6.8 Service form groups, final (user decision; completes D5.9)

The groups follow the structure of the service page:

| Group | Fields |
| --- | --- |
| **Põhiinfo** | title, summary, image |
| **Neli küsimust** | audience, benefit, cost, and the three next-step fields, which answer the fourth question, "Mida teha nüüd?" |
| **Lisainfo ja kontakt** | `field_details`, counselling point |
| **Liigitus** | all taxonomy fields and "featured" |

`insa_core` implements them in step 9, along with the matching form order.

### D6.9 Admin toolbar: core Toolbar, not Navigation (user decision)

- **Background:** the user first approved core's Navigation module, which Drupal CMS uses. Navigation, however, requires Layout Builder (`drupal:layout_builder` in `navigation.info.yml`). Enabling it would switch on a second page builder, which CLAUDE.md's hard rule excludes ("Drupal Canvas … No other page builder").
- **Decision:** core **Toolbar** instead. It depends only on `breakpoint`, which is already enabled, works with Claro and Canvas, and gives administrators and evaluators a menu bar (Annex 7, 5.1). The reason is recorded in `docs/MODULES.md`.
- **Check:** after a fresh install, `config:status` is clean and the status report has no errors. Step 12 grants `access toolbar` to the editorial roles and the evaluator.

### D6.10 Follow-up for step 11: keyboard tests on the real home page (user decision)

Once the Canvas home page exists (step 11), the keyboard tests (skip link first, visible focus) move from the 404 page back to the home page in all three languages. The comment in `tests/playwright/tests/empty-pages.a11y.spec.ts` says so.

### D6.11 CLAUDE.md test command

CLAUDE.md's Playwright command now runs inside DDEV, as the user approved: `ddev exec -d /var/www/html/tests/playwright npx playwright test`.

## Step 7: Component library (2026-11-26)

### D7.1 `insa_core` starts in step 7

- **Reason:** spec step 7 asks for a hidden style-guide route, `/insa/components`. Routes need a module, and spec section 1A allows only `insa_core` and `insa_review` as custom modules.
- **What it contains now:**
  - the route
  - `ComponentLibraryController`
  - its own permission, `view insa component library`, which no role holds, so only the administrator can see the page
  - Estonian and Russian `.po` files for its few interface strings
- **Later:** step 9 adds the translation notice, the security headers, the field constraints (D5.8) and the form groups (D6.8).

### D7.2 The 19 components

All components in spec section 4 exist in `web/themes/custom/insa/components/`, each with `.component.yml`, `.twig`, `.css` and a `README.md`. The site header also has `.js`.

| Group | Components | In the Canvas library |
| --- | --- | --- |
| Layout | `section`, `card-grid` | yes |
| Navigation | `site-header`, `site-footer` | yes |
| Navigation | `breadcrumb` | no: `noUi` (D7.3) |
| Content | `hero`, `page-title`, `text`, `teaser`, `accordion`, `empty-state` | yes |
| Content | `translation-notice` | no: `noUi`, rendered by the block plugin from step 9 |
| Services | `life-situation-card`, `service-card`, `service-facts`, `next-step`, `event-card` | yes |
| Services | `filter-bar` | no: `noUi`, wraps the Views exposed form from step 8 |
| Contact | `contact-block` | yes |

- **Canvas:** it accepted all 16 library components, with English labels, and created a library folder per group. The component and folder configuration is exported.
- **Metadata check:** the generator that wrote the components also checked Canvas's eligibility rules: every prop and slot has a title, every required prop has an example, there's no `maxLength`, and `minItems` appears only on required arrays.

### D7.3 Where the components go beyond spec section 4

- **`breadcrumb`** keeps the spec's `items` as a list of label and URL objects. Canvas can't store that shape (D2.4), so the component is marked `noUi`. Step 10 renders it through core's breadcrumb block, with the trail coming from `insa_core`.
- **`site-header`** gets a third slot, **`branding`**, for the site name or logo. Spec section 4 names "Logo" in the purpose but gives no prop for it. The site name comes from Drupal's branding block, so it stays translatable configuration.
- **`teaser`** gets **`heading_level`** (2 or 3), like `section`, so that spec section 6's "headings never skip levels" holds both where a teaser stands alone (home) and inside sections (About).
- **`accordion`** is a native `details` and `summary` element: keyboard-operable and announced as expandable without JavaScript. Only `site-header` needs JavaScript (spec section 4: JavaScript only where interaction requires it).
- **`hero`** renders the page's `h1`, so on the home page the purpose statement is the first heading (spec section 2).
- **Landmarks come from the page:** `site-header` and `site-footer` render no `header` or `footer` element of their own, because `page.html.twig` already provides those landmarks, and the `nav` comes from the menu block placed in the slot. That avoids duplicate landmarks.
- **Fixed interface strings:** the questions in `service-facts` ("Who is it for?" and the rest), "What to do now?", the field labels in `contact-block` and the external-link text are translatable interface strings, the same on every page. Everything else is a prop or a slot.

### D7.4 Interface translations of the theme and `insa_core`

- **Files:** `web/themes/custom/insa/translations/{et,ru}.po` and `web/modules/custom/insa_core/translations/{et,ru}.po` (spec section 5).
- **How they're imported:** both projects declare `interface translation project` and a local `interface translation server pattern` in their `.info.yml`. Locale checks local server patterns even with `use_source: local` (D3.4), so `drush locale:check` and `drush locale:update` import them with no extra step. The import was verified after a fresh install.
- **No duplicates:** strings that already have a Drupal community translation ("Breadcrumb", "Email", "Languages", "Menu", "Skip to main content") aren't repeated, so the files never override them.
- **Status:** all Estonian and Russian strings in these files are AI drafts, listed in `docs/AI-USE.md` for review.

### D7.5 Long text: the check found a real overflow, now fixed

- **The test:** the component library renders every component a second time with long Russian text and a 40-character unbroken word (spec section 6). The Russian sentence is 47% longer than its Estonian equivalent, stricter than the spec's "about 30%".
- **First run:** at 375 px the page scrolled horizontally. Text inside flex and grid layouts (the accordion heading, contact links, the event card) can't shrink below its longest word under `overflow-wrap: break-word`.
- **Fix:** the theme uses `overflow-wrap: anywhere`, which breaks a word only when it doesn't fit on a line of its own but lets flex and grid items shrink. Screenshots show normal text wrapping at word boundaries, with only the 40-character word broken at the line end.
- **Result:** no horizontal scrolling at 375 px or at 1440 px.

### D7.6 Tooling adjustments

- **PHPCS:** the component READMEs are exempt from Drupal's 80-character line limit for text files (`Drupal.Files.TxtFileLineLength`), because Markdown tables can't be wrapped. Every other rule still applies.
- **PHPStan:** `drupal.drupal_root` was removed from `phpstan.neon.dist`, because `mglaman/phpstan-drupal` now reports it as deprecated (it finds Drupal by itself).

### D7.7 Done criterion: every component renders and the style guide is axe clean

- **The page:** `/en/insa/components` shows all 19 components, each with its example values (`lang="en"`) and with long Russian text (`lang="ru"`). The English URL keeps the example values and the interface strings in one language.
- **Tests (`tests/playwright/tests/component-library.a11y.spec.ts`), all passing:**
  1. Anonymous visitors get 403.
  2. At 375 px and 1440 px, all 19 components render in both variants, there's no horizontal scrolling, and axe (WCAG 2.0, 2.1 and 2.2 A/AA) finds **0 violations**.
  3. Site header below 1200 px: the "Menu" button has `aria-expanded`, Enter opens the menu and moves focus to its first link, and Escape closes it and returns focus to the button.
  4. Site header from 1200 px: the menu is always shown and the button is hidden.
- **Full suite:** 17 of 17 tests pass after a fresh `ddev insa-install`. Afterwards `config:status` is clean and the status report has no errors.
- **Login in tests:** the tests that log in run one after another. A Drupal one-time login link stops working as soon as the same user logs in elsewhere, and parallel runs did exactly that to each other.

### D7.8 Follow-ups

- **Step 8:** the Views exposed form uses `filter-bar`, and the empty result uses `empty-state`.
- **Step 9:** the `insa_translation_notice` block renders `translation-notice`.
- **Step 10:**
  - core's breadcrumb template renders `breadcrumb`
  - the global regions use `site-header` and `site-footer`
  - library hygiene hides core and contributed components editors shouldn't use
  - check how component labels appear in the Canvas library in each language (D3.5)

## Step 8: Views (2026-11-26)

### D8.1 The views

| View and display | What it lists | Notes |
| --- | --- | --- |
| `insa_services` · `page_1` | Services, at `/teenused`, `/en/services` and `/ru/uslugi` | Exposed filters `life_situation`, `level`, `format` and `city`, all optional; AJAX on; 12 per page with a full pager; sorted by name |
| `insa_services` · `featured` | Services with "featured" checked | 3 items |
| `insa_services` · `related` | Services with the same life situation as the service on the page, without that service | 2 items; arguments from the node page (`taxonomy_tid` default with "node", and node ID excluded) |
| `insa_events` · `upcoming` | Events that haven't ended, soonest first | 3 items. "Date ≥ today" (spec section 4) is read as end ≥ now, so an event running today still shows |
| `insa_news` · `latest` | The newest news | 2 items |

- **Shared base of every display** (spec section 4):
  - published nodes of one type
  - filter "translation language = interface language", with rendering in that same language, so a list never mixes languages
  - `DISTINCT` (reference filters join multi-value fields) and tag-based caching
- **Labels:** written in Estonian, with English and Russian configuration translations (D4.1). That covers titles, filter labels, the "Näita teenuseid" button, the introduction text, pager labels and block descriptions.
- **Canvas:** it lists the four blocks as components in an "INSA" folder, ready for the home page in step 11.
- **Localised list paths:** `/en/services` and `/ru/uslugi` are path aliases of `/teenused`. Aliases are content, so they're in `recipes/insa_site/content/path_alias/`. Views then generates the localised URL itself.

### D8.2 Filters use term keys, not term IDs

- **The URLs:** `?life_situation=learning&level=a2`, not term IDs. Spec section 4 asks for keys "if feasible". Here they're needed: the main menu links of step 10 point to filtered lists, the tests must not depend on term IDs (spec section 3), and term IDs depend on the import order of the recipe.
- **How:** `insa_core` adds the Views filter plugin `insa_term_key` (`TermKey`). `ViewsHooks::viewsDataAlter()` offers it for every node field that references one vocabulary with `field_key`.
  - The options are the terms in the current language, keyed by `field_key`.
  - At query time the keys become term IDs.
- **Unknown keys** (stale links) match nothing, so the empty state appears, without an error message.
- **Serialisation:** the plugin keeps its services in protected, writable properties, because Views serialises its handlers and `DependencySerializationTrait` restores only such properties. PHPStan caught the first version, which used private read-only ones.

### D8.3 AJAX and the Apply button (interpretation of spec section 6)

- **The spec says** the filters work "without JavaScript (submit button kept, visually de-emphasised when AJAX runs)".
- **The implementation:** the Apply button is always there. With JavaScript the form is submitted by AJAX, and while the request runs the button is disabled and shown de-emphasised, with a grey surface. The page doesn't reload.
- **Not added: filtering on change, without the button.** With the keyboard a select changes its value on every arrow key, so filtering on change would reload the results while the user is still choosing. That is a WCAG 3.2.2 (On Input) risk. If the spec meant this, it needs a decision.

### D8.4 Result count and its announcement

- **The count** ("Leiti 2 teenust", "2 services found", "Найдено 2 услуги") is a translatable plural in the theme template, with Estonian's two plural forms and Russian's three. It's shown in `filter-bar`'s `role="status"` region.
- **The announcement:** Views AJAX replaces the whole list, including that live region, and screen readers don't reliably read a live region that arrives with its text already in it. So `filter-bar.js` passes the new count to `Drupal.announce()`, whose live region stays on the page.
- **The form:** the filters are grouped in a fieldset with the legend "Filtreeri teenuseid" (theme template for the exposed form), and every select has a visible label.

### D8.5 Rows are rendered by the components

- **Teaser displays:** the `teaser` view displays of service, event and news have no fields. The theme's `node--{service,event,news}--teaser.html.twig` templates render `service-card`, `event-card` and `teaser`.
- **Props in the current language** come from `insa.theme`:
  - term labels through the entity repository
  - event dates written as `12.03.2027, 17:00–19:00`, which reads the same in Estonian and Russian and avoids grammatical forms of month names
  - event languages from the translated option labels
  - the terms are cache dependencies, so renamed terms appear at once
- **Duplicate tags:** a tag appears only once on a card. The spec has `online` both as a format and as a city, both labelled "Veebis".
- **Result lists** use the HTML list style with the classes `card-grid card-grid--N`, so they keep list semantics, and `insa_preprocess_views_view_list()` attaches the card-grid component's styles.
- **Page titles:** `page-title.html.twig` renders the `page-title` component, so every page's h1 looks the same.

### D8.6 Empty state

- **Without results** the list shows `empty-state`, with "Näita kõiki teenuseid" as the way back.
- **Not yet:** the counselling link that spec section 2 also names for the empty state needs the general counselling point, which is sample content (step 13). Step 13 adds it. The service list screen's `contact-block` is part of that follow-up as well.

### D8.7 How components take slots

The components print slots as variables (`{{ filters }}`). Slot content is therefore passed as a variable, `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`, which is also how Canvas fills them. A `{% embed %}` block override doesn't reach them. The first version of the list template used `embed`, so the form and the "show all" link went missing. The tests found it, and the component READMEs now state this rule.

### D8.8 Done criterion: the filtered list works with and without JavaScript

- **Test data:** before the run, `tests/playwright/global-setup.ts` creates `[test]` content with `fixtures/create.php`, and `global-teardown.ts` deletes it:
  - a counselling point
  - four services: one in all three languages, one Estonian only, one in Estonian and English, and a draft
  - a future and a past event
  - three news items
- **Assertions** are on those titles, so the tests stay valid when the sample content of step 13 exists.
- **New tests (`tests/service-list.spec.ts`):**
  1. **Without JavaScript:** the form filters by key through the URL, the count matches the cards, an empty result shows the empty state, and its link leads back to all services.
  2. **Without JavaScript:** keys in the URL filter, and an unknown key shows the empty state.
  3. **With JavaScript:** Apply updates the list without reloading the page, the count is announced through `Drupal.announce()`, and the button is usable again afterwards.
  4. **Languages:** `/en/services` and `/ru/uslugi` list only content translated into that language, and the draft never appears.
  5. **Axe:** the list, filtered and empty, passes in Estonian, English and Russian (0 violations).
- **Blocks:** they aren't placed until step 11, so they were executed directly: featured, related (for the A2 course: the other published service with the same life situation), upcoming (the 2020 event is excluded) and latest (the two newest). The related block's default arguments on a real node page are checked in step 10.
- **Full suite:** 24 of 24 tests pass after a fresh `ddev insa-install`. Afterwards `config:status` is clean and the status report has no errors. Screenshots at 375 px and 1440 px show no horizontal scrolling.

## Decisions after step 8 (2026-11-26)

### D8.9 D8.3 approved: the Apply button stays, no filtering on change (user decision)

- **Decision:** the user approved D8.3 as implemented. The service list filters only when Apply is pressed. With JavaScript, Apply submits by AJAX, and the button is disabled and de-emphasised while the request runs.
- **Reason (WCAG 3.2.2 On Input):** changing a form control must not cause a change of context unless the user was told beforehand. With the keyboard, a select fires a change event on every arrow key. Filtering on change would therefore replace the result list, and with it the form, while the user is still choosing an option, and keyboard and screen reader users would lose their place. Without JavaScript, the button is the only way to submit anyway.
- **Spec:** the filter wording in spec section 6 was corrected to say this.

### D8.10 Plan for step 11: minimal sample content in the site recipe (user decision)

- **Content:** step 11 adds a minimal set of sample content to `recipes/insa_site/content`, so the home page can be reviewed with real blocks:
  - 3 featured services, including the journey's "Eesti keele kursus A2, õhtune, Tartu"
  - the general counselling point and the Tartu counselling point
  - 3 events
  - 2 news items
- **Completion:** step 13 completes the full set and the translations.
- **D8.6:** the counselling link of the service list's empty state is wired as soon as the general counselling point exists, which means step 11.


## Step 9: insa_core (2026-11-26)

### D9.1 Kernel tests run in DDEV and CI

`.ddev/config.yaml` now sets `SIMPLETEST_DB`, `SIMPLETEST_BASE_URL` and `BROWSERTEST_OUTPUT_DIRECTORY`, as CI's `static` job already does (the follow-up from D1.9). CLAUDE.md's `ddev exec vendor/bin/phpunit -c web/core web/modules/custom` runs the kernel tests as it stands.

### D9.2 Translation notice block (spec section 5)

- **What it is:** `insa_translation_notice` (`TranslationNoticeBlock`) renders the `translation-notice` component.
- **When it shows:** on an entity's own page (`entity.*.canonical`), when the entity is translatable and has no **published** translation in the interface language. An unpublished translation counts as missing, because readers would see the source instead. It links to the source version. Everywhere else it renders nothing.
- **Message:** "This page is not available in @language." Each language's translation names its own language grammatically, for example "Эта страница недоступна на русском языке.", rather than splicing a language name into the sentence. The notice only ever shows in that language, so this always reads correctly.
- **Link text:** "Read it in Estonian". All content is created in Estonian (language not alterable, D4.2); otherwise the text is "Read the original version".
- **Caching:** per route (and so per entity) and per interface language, with the entity's cache tags (spec: "cacheable per route, language and entity").
- **Canvas:** its settings schema is fully validatable and it has no required context, so Canvas lists it as a block component. Step 10 places it in the global header region.

### D9.3 Field-mapping helper: a counselling contact block (spec section 4, item 3)

- **The check:** Canvas's own suggester (`PropSourceSuggester`) was asked what it offers for `contact-block`'s props in a service template.
  - It maps four of the six props to fields of the **referenced** counselling point: heading (its title), email, booking link and opening hours. That confirms D2.5.
  - **`phone`:** not mappable. Canvas deliberately excludes telephone fields (`EntityFieldPropSourceMatcher::IGNORE_FIELD_TYPES`, with a Canvas `@todo` for a later `tel:` URI).
  - **`languages`:** not mappable. The list field offers only machine values (`et`, `ru`), not translated labels.
  - The counselling point's own template has the same gap.
- **Option rejected: a computed field.** Canvas skips read-only base fields, and computed fields are read-only, so it would only work by declaring a computed field writable.
- **Decision:** the spec's other fallback, "a small block plugin". `insa_counselling_contact` (`CounsellingContactBlock`) renders the whole `contact-block`:
  - for a counselling point, its own details
  - for any node with `field_counselling_point` (a service), the referenced point's details
- **Rendering details:**
  - the current language's translation
  - phone as text (the component makes the `tel:` link)
  - languages as translated option labels
  - booking link as a URL
- **Access and caching:** the block checks view access to the counselling point, with cacheability, so an unpublished point never shows to people who can't see it. It varies by route and content language.
- **Finding the node:** the block finds its node through the route, from any node parameter, so it has no required context, which Canvas block components can't have. Canvas lists it as a block component for the templates of step 10.

### D9.4 Security headers (spec section 7)

`SecurityHeadersSubscriber` adds these to every main response. Core already sends `X-Content-Type-Options: nosniff` and `X-Frame-Options: SAMEORIGIN`.

| Header | Value | Where |
| --- | --- | --- |
| `Content-Security-Policy` | `default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'` | Public pages; not admin routes or Canvas routes (`/canvas/...`) |
| `Strict-Transport-Security` | `max-age=31536000` | HTTPS responses; off on local DDEV sites |
| `Referrer-Policy` | `strict-origin-when-cross-origin` | Every page |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=(), payment=(), usb=()` | Every page |

- **Changed after step 15 (D15.3):** `script-src` also allows a per-response nonce and `https://static.cloudflareinsights.com`, for the scripts Cloudflare injects.
- **No `'unsafe-inline'`.** The icon sprite's inline `style` attribute, the only one on public pages, became a class. Drupal's settings are a JSON data block, which a policy doesn't block.
- **The policy covers public pages only.** The Canvas editor, CKEditor 5 and Canvas previews rely on inline styles and frames. Canvas's editor routes aren't admin routes, so the subscriber also matches route paths starting with `/canvas`. Admin pages are seen only by logged-in staff.
- **HSTS is off locally:** `settings.php` sets `$settings['insa_hsts_max_age'] = 0` on DDEV, so browsers don't pin HTTPS for the local host name. Elsewhere the default applies; step 17 sets the production value (the "headers check").
- **Checked:**
  - **Kernel tests:** the HTTPS, HTTP, admin and Canvas cases.
  - **Browser tests:** the headers are present on three public pages, there are no policy violations on them or during AJAX filtering, and the Canvas editor opens with no policy.
- **Follow-up for step 11:** Canvas renders the home and About pages. Their public pages must be rechecked for policy violations, in case Canvas outputs inline styles.

### D9.5 Constraints the configuration can't express (D4.5, D5.8)

Added in `ContentModelHooks::entityBundleFieldInfoAlter()`:

- **Service summary:** `Length` at most 300 characters.
- **Event city:** `Count` at most 1. The storage is shared with services, which may have several cities.
- **Term keys:** `Regex` allows only `[a-z0-9_]`, with the message "Use only lowercase letters, digits and underscores."
- **Unique keys:** the new constraint `InsaUniqueTermKey` makes a key unique **within its vocabulary**. Core's `UniqueField` checks the whole entity type, but `online` legitimately exists both as a service format and as a city.

### D9.6 Service form groups and the event city field

- **Service form:** fieldsets "Põhiinfo", "Neli küsimust", "Lisainfo ja kontakt" and "Liigitus", in the order of the service page (D6.8). A group whose fields are all hidden, as on translation forms, is hidden too. The strings are English in code with Estonian and Russian translations.
- **Event form:** the city is a set of radio buttons with "- None -", instead of checkboxes, matching the one-city constraint.

### D9.7 Done criterion: kernel tests pass

- **Kernel tests:** 19 in `web/modules/custom/insa_core/tests/src/Kernel/`, all passing:

| Test | Covers |
| --- | --- |
| `TranslationNoticeTest` (spec section 5) | untranslated, translated, unpublished translation, non-entity route, cache contexts |
| `CounsellingContactBlockTest` | service shows the referenced point, the point shows itself, unpublished point hidden, non-node route |
| `SecurityHeadersTest` | subscriber registered, all headers over HTTPS, HSTS rules, no policy on admin or Canvas routes |
| `ContentModelConstraintsTest` | summary length, one city per event, key format, key uniqueness within a vocabulary |
| `NodeFormTest` | service form groups, hidden empty group, event city as radio buttons |

- **Browser:** 31 tests pass, including the 7 new ones in `tests/security-and-editing.spec.ts`.
- **Fresh install:** a fresh `ddev insa-install` ends with a clean `config:status` and no status report errors. PHPCS and PHPStan report no errors.
- **Canvas config:** Canvas generated components for the two new blocks, and their configuration is exported.

### D9.8 One admin login per browser test run

`global-setup.ts` now logs in once and saves the browser state (`.auth/admin.json`, not in git). Tests that need the administrator use that state. That replaces the serial mode from D7.7, because one-time login links also invalidated each other across test files.

## Step 10: Canvas global regions, content templates, library hygiene (2026-11-26)

### D10.1 VERIFY: global regions are Canvas page variants (spec sections 2 and 5)

- **Finding:** Canvas 1.11 deprecated its region entities (`PageRegion`), and Canvas 1.13 builds the page chrome with **page variants** (`canvas.page_variant.*`) instead.
  - A page variant is one component tree for the whole page. It replaces `page.html.twig` on every front-end route; admin routes keep core's block layout.
  - Exactly one `marker.page_content` component marks where the route's own content goes.
  - Canvas adds no page title by itself: the title is a placed block. Status messages render automatically only when no messages block is placed.
  - Which variant renders: the content template's choice, otherwise the site default (`canvas.settings:default_page_variant`).
- **Result of the VERIFY:** Canvas supports content templates for nodes, and global regions in the form of page variants. No fallback is needed.
- **Decision:** two page variants, both built on a new component, `page-frame`:

  | Variant | Used by | Header | Main | Footer |
  | --- | --- | --- | --- | --- |
  | `insa_default` (site default) | Pages whose title comes from Drupal: lists, login, error pages | `site-header` with the site name, main menu and language switcher blocks | Messages, tabs, actions, page title, page content | `site-footer` with the footer menu block, a `text` component with the contact, organisation name and address |
  | `insa_entity` | The three content templates; the Canvas pages of step 11 | Same | Messages, tabs, actions, **translation notice**, page content (no title block: the template shows the title with `page-title`) | Same |

- **`page-frame` (20th component):** renders the `header`, `main` and `footer` landmarks around three slots. A variant is a component tree, so the landmarks have to come from a component, and `site-header` and `site-footer` deliberately render no landmark of their own (D7.3). `main` keeps `id="main-content"` for the skip link. It is hidden in the Canvas library (D10.7). The component library page lists it without a rendering (`thirdPartySettings.insa_core.library_preview: false`): it is the page itself, and a second `main` inside the library page would be wrong.
- **Translation notice inside main:** spec section 5 places it below the header. It is at the top of `main` instead. Visually that is the same place, but this way it's inside the landmark the skip link jumps to, so people who skip the header still hear it. Only `insa_entity` has it, because the notice concerns entities, and only content templates and Canvas pages show entities.
- **Theme cleanup:** the seven block placements of step 6 were temporary until this step (D6.2) and are removed, together with the `header`, `highlighted` and `footer` regions. `page.html.twig` now renders only `main`. Drupal uses it only where no variant applies, for example in Canvas's own preview of a variant. Core puts messages and the main content into the `content` region.

### D10.2 Content templates (spec section 5, items 2 to 4)

All three use view mode `full` and page variant `insa_entity`, and are enabled (`status: true`).

| Template | Components, in order |
| --- | --- |
| `node.service.full` | breadcrumb block (D10.4) · `page-title` (title, summary) · `service-facts` (audience, benefit, cost, details) · `insa_next_step` · `insa_counselling_contact` · `section` "Seotud teenused" with the Views block `insa_services:related` in its slot |
| `node.counselling_point.full` | `page-title` (title) · `insa_counselling_contact` |
| `node.event.full` | `page-title` (title, summary) · `insa_event_details` · `insa_next_step` (registration) |

- **Field mappings:** Canvas maps props to fields by itself (`entity-field` inputs): title, summary, and the processed text of the three formatted fields.
- **Related services:** `section` hides itself when its content renders empty (step 10 change, see its README), so a service without related services shows no lone heading. The related block lists only content in the page's language (D8.1). Checked on a real node page, the D8.8 follow-up.
- **Translation:** static texts are language overrides of the configuration (`config/sync/language/en|ru/canvas.*`), where Canvas Translate stores them too:
  - the section heading
  - the block labels (hidden on the page)
  - the footer address and contact text
  - the variant labels and descriptions
- **How they were made:** a generator script built the trees, validated them with Canvas's own validation (`getTypedData()->validate()`) and saved them. The result was exported to `config/sync`.

### D10.3 VERIFY: props from fields Canvas can't map; helper blocks (spec section 5, item 3)

- **Finding:** Canvas's suggester (`PropSourceSuggester`) left these props unmapped:
  - `next-step`:
    - `type`: an enum can't be fed from a list field.
    - `is_external`: maps only to a boolean field.
  - `event-card` `date_text`: there's no source for a date range as text.
  - `event-card` `language_badges`: the list field offers machine values, not translated labels.
  - `contact-block` phone and languages (D9.3).
- **Decision:** the spec's fallback, small block plugins in `insa_core`. They share `NodeRouteBlockBase`:
  - The node comes from the route, so the blocks have no required context, which Canvas block components can't have.
  - Each block uses the current language's translation, and is cached per route and language with the node's cache tags.

  | Block | Renders | From |
  | --- | --- | --- |
  | `insa_next_step` | `next-step` | Service: label, URL and type fields; `is_external` from the URL. Event: the registration link, labelled with its link text or "Register for the event", type `register`. Nothing without a URL. |
  | `insa_event_details` | `event-card` without title and link | Date and time as text (for example "12.03.2027, 17:00–19:00", site time zone), venue, translated language labels |
  | `insa_counselling_contact` | `contact-block` | Unchanged from D9.3, now on the new base class |

- **`event-card`:** `title` and `url` are now optional, because on the event's own page the `h1` is the title. Only `date_text` is required.
- **Shared date format:** the date text comes from the new `EventDates` service, which the event teaser (`insa.theme`) uses too.
- **`contact-block`:** no longer prints an empty channel list for a counselling point without phone, email or booking link.

### D10.4 Service breadcrumb (spec section 2)

- `ServiceBreadcrumbBuilder` (priority 1000) builds the trail on service pages: Home › the service's first life situation › the service.
  - The life situation links to the service list filtered by its key (`/teenused?life_situation=learning`).
  - The service itself is the last item, without a link.
- The template places core's breadcrumb block. The theme's `breadcrumb.html.twig` renders the `breadcrumb` component, which marks the last item with `aria-current="page"`.
- **Caching:** per route and content language, with the node and term cache tags.

### D10.5 Deviation: `field_details` in `service-facts`, not an accordion (spec section 5, item 3)

- **Spec:** "`accordion` with `field_details`".
- **Why not:** Canvas maps fields only to props, never to slots, and the accordion's text is its `content` slot. The `text` component in the slot doesn't work either, because its `text` prop is required and Canvas doesn't map an optional field (`field_details`) to a required prop.
- **Instead:** `field_details` maps to `service-facts`'s optional `details` prop (step 7). It appears after the cost, under "Lisateave" ("More details"), and only when the field has content.
- **Alternative if the accordion is wanted:** a fourth helper block that renders `accordion` with the field. Not built without a decision, because the result for readers is the same text, one click further away.
- **Resolved in step 11:** the user chose the accordion (D11.1).

### D10.6 Menus and footer content

- **Menus:** `main` (header) and `footer` each hold the five life situations, linking to `/teenused?life_situation=<key>`. The list's aliases turn that into `/en/services?…` and `/ru/uslugi?…`.
  - Menu links are content: translation is enabled for `menu_link_content`, and the ten links with their en and ru translations are in `recipes/insa_site/content/menu_link_content`. Their titles are the term names.
  - "About INSA" and the header's "Contact" link (spec section 2) follow in step 11, when those pages exist.
  - Translating menu links is content translation (`translate menu_link_content`), not configuration translation. Step 12 grants it with the roles.
- **Footer:** sample organisation details, all invented:
  - address "Näidistänav 1, 10111 Tallinn"
  - contact "info@example.com" (a reserved domain), with en and ru text
  - The real details are the authority's to supply.
- **Legal links:** spec section 4 lists them for `site-footer`, but section 2 names no legal pages, so there are none yet. Open question for step 11.
- **Resolved in step 11:** two legal pages and the footer contact marked as sample (D11.2).

### D10.7 Library hygiene (spec section 5, item 5)

- **The Canvas library shows 21 components:**
  - 14 `insa` SDCs: accordion, card-grid, contact-block, empty-state, event-card, hero, life-situation-card, next-step, page-title, section, service-card, service-facts, teaser, text
  - the four `insa` Views blocks
  - the three helper blocks: `insa_counselling_contact`, `insa_event_details`, `insa_next_step`
  - (`marker.page_content` is enabled as well, but Canvas never offers markers in the library)
- **Hidden** (`status: false` on `canvas.component.*`):
  - `page-frame`, `site-header`, `site-footer`, `insa_translation_notice`
  - every core block: branding, menus, language switcher, messages, page title, tabs, actions, breadcrumb, login, "Powered by" and so on
  - Components with `noUi` (breadcrumb, filter-bar, translation-notice; D7.3) never reach Canvas.
- **Hidden components still render** in the variants and templates that use them: Canvas validates configuration trees against hidden components too. An administrator can show one again at `/admin/appearance/component`, for example to add a block to a variant.

### D10.8 Canvas renders slot examples as live content

- **Finding:** when a slot holds no component, Canvas renders the slot's first `examples` value on the live page (`JsonSchemaPropsComponentSourceBase`, "Use the first example defined in SDC metadata"). With the step 7 metadata:
  - The empty footer contact slot showed "+372 600 0000".
  - An empty `hero` actions slot would show an English "See all services" link on an Estonian page.
  - That is hard-coded visible text, which CLAUDE.md rules out.
- **Decision:** no slot has `examples`. The component library's demo content moved to `thirdPartySettings.insa_core.demo_slots` in the same metadata files, which core's SDC schema allows. The library controller reads it from there.
- **Props keep their examples:** Canvas uses them only as the first value of a required prop when an editor adds a component, where the editor sees and changes them.
- **Configuration side effect:** the metadata change gave nine components a new version. Canvas keeps old versions while trees use them. So the components with more than one version were deleted and rediscovered before the trees were built, and the exported configuration holds one version each.
  - Rediscovery from Drush created Estonian-named duplicates of three library folders ("Vormid", "Menüüd", "Süsteem"). They were merged back into "Forms", "Menus" and "System".
  - The first fresh install showed `config:status` differences for the two new blocks: once Locale imported `insa_core`'s Estonian strings, Canvas regenerated them with Estonian labels ("Järgmine samm", "Sündmuse andmed") and a new version. As in D6.6, the exported configuration now holds that post-install state, and a second fresh install is clean.

### D10.9 Done criterion: a service node renders fully through its template

- **Browser tests** (`tests/playwright/tests/content-templates.spec.ts`, 8 new):
  - In et, en and ru, the A2 course, opened from the filtered list, renders through its template:
    - header and footer with the five life situations, and the footer contact
    - breadcrumb Home › Õpin eesti keelt › title
    - the `h1`
    - the four fixed questions in order, the last one answered by the next step (spec 3.3)
    - the next-step link and the counselling contact
    - 0 axe violations
  - Related services show the other Estonian service of the same life situation, but not the page itself. The English page has none.
  - A service with no English translation shows the translation notice inside `main`, linking to the Estonian page, with 0 axe violations.
  - The counselling point and event templates render their fields, with 0 axe violations. The event shows 17:00–19:00 for a 15:00–17:00 UTC fixture.
  - An administrator can open the service template in the Canvas editor, and the preview shows the service.
- **Existing tests:**
  - Empty pages now also check for exactly one `footer`.
  - The security-headers test includes a service page, which Canvas renders, with no policy violations. Recheck the Canvas pages in step 11 (D9.4).
  - Three locators use `exact: true`, because the footer menu "Elusündmused" also matches the label "Elusündmus".
- **Kernel tests:** `TemplateHelpersTest` covers the next step of a service and of an event, event details on one day and over two days, and the service breadcrumb. 23 tests in all, passing.
- **Full suite:** 40 browser tests pass after a fresh `ddev insa-install`. `config:status` is clean, the status report has no errors, and PHPCS and PHPStan report no errors.

## Step 11: Canvas pages home and about, front page (2026-11-26)

### D11.1 Service details in an accordion (user decision, resolves D10.5)

- **Decision (user):** the service page shows `field_details` in the `accordion` component, as spec section 4 says. The offer's solution description states that details sit in accordions, so the prototype must match it.
- **How:** a fourth helper block, `insa_service_details` (`ServiceDetailsBlock`), on the same base class as the others (D10.3).
  - It renders `accordion`, closed, with the heading "Lisateave" ("More details") and the field's text in the `content` slot.
  - Canvas can't fill a slot from a field, so this has to be a block.
  - Without details it renders nothing.
- **Template:** the block follows `service-facts`, before the next step, in spec section 4's order. `service-facts` no longer gets `details`; its optional prop stays for other uses.

### D11.2 Legal pages and links (user decision, resolves D10.6)

- **Decision (user):** two short Canvas pages with clearly marked sample text, linked from the footer:
  - "Ligipääsetavuse teatis" (accessibility statement), which Estonian public-sector sites must have
  - "Isikuandmete töötlemine" (privacy notice), which closes the missing-privacy-policy finding of the 2025 analysis
  - The footer contact stays marked as sample.
- **Pages:** trilingual, with aliases `/ligipaasetavus` (`/accessibility`, `/dostupnost`) and `/isikuandmed` (`/privacy`, `/personalnye-dannye`).
  - The title's lead says "Näidistekst. …" ("Sample text. The foundation writes and approves the real text before the website is published.").
  - Contacts use example.com.
- **Headings need sections:** Canvas's block text format (`canvas_html_block`) allows no headings, and Canvas locks it against changes ("Drupal Canvas text formats cannot be modified"). Each subheading is therefore a `section` with a `text` inside. The `text` component's description told editors to use headings, and now tells them to use a section instead.
- **Menu:** the new menu `insa_legal` ("Õiguslik teave", translated) holds the two links. Its block sits in `site-footer`'s `links` slot after the life situations, in both variants, as its own `nav` with its own name. The footer styles space the two menus as separate groups. The block is hidden in the Canvas library.
- **Footer contact:** "Näidiskontakt: info@example.com" ("Sample contact", "Пример контакта"). The address "Näidistänav 1" was already a sample.
- **Spec note:** spec section 3 says no other Canvas pages are required. That remains true; these two were added by decision.

### D11.3 VERIFY (D2.7): published content can't be imported under the editorial workflow; fixed in insa_core

- **Finding:** core's content importer validates every entity before saving it.
  - A new node always starts in the workflow's initial state, Draft.
  - The `editorial` workflow allows no Draft → Published transition (spec section 5: Draft → Needs review → Published).
  - So every published sample node failed validation: "Invalid state transition from Draft to Published". Importing nodes as drafts would leave the site without public content.
- **Options rejected:**
  - Allowing Draft → Published would break the spec's review step for editors.
  - Publishing in `insa-install` after the import would add a step the spec's install order doesn't have, and a recipe can't run code.
- **Decision:** a narrow exemption in `insa_core`.
  - `hook_validation_constraint_alter()` gives core's `ModerationState` constraint a subclass of its validator.
  - The subclass lets a **new entity that is being synced** arrive in any state that exists in its workflow. Core's importer and migrations sync entities. Editors in the user interface never do.
  - Every other save, including saving an existing entity while syncing, gets core's full validation.
- **Check:** `ModerationImportTest` covers four cases:
  - a new published node is refused in the editor and accepted when syncing
  - an unknown state is refused while syncing
  - an existing node keeps the transition rules while syncing
- **Result:** a fresh `ddev insa-install` imports all ten sample nodes as published.

### D11.4 The general counselling point (resolves the D8.6 follow-up)

- **Setting:** `insa_core.settings:general_counselling_point` holds the **UUID** of the general counselling line. UUIDs come from the recipe and are the same on every install; node IDs aren't.
- **`GeneralCounselling`** (service) loads it in the current language, with access check and cacheability.
- **Where it's used:**
  - **Service list:** the `contact-block` of the general line follows the list, as in the section 2 screen. The empty state offers "Küsi nõustajalt" ("Ask a counsellor") next to "Näita kõiki teenuseid".
  - **`insa_counselling_contact` block:** on a page without a node (the service list, a Canvas page) it now shows the general point.
- **Header contact link** (spec section 2): `site-header`'s `contact_label` and `contact_url` in both variants, "Kontakt" → `/et/noustamine/noustamise-infoliin`. The en and ru values are overrides.
- **Home page:** its counselling block has the general line's details as Canvas props, as spec section 4 asks, so editors can change it there.

### D11.5 News keep their publication date in the recipe

- **Finding:** core's exporter leaves out `created` dates ("default content should be created upon import"). Both news items got the install time, so "Latest news" had no defined order.
- **Decision:** `DefaultContentSubscriber` in `insa_core` marks `created` exportable for news items only. Other content is still created at install time. `DefaultContentExportTest` checks both cases.

### D11.6 VERIFY (D2.7): Canvas pages round-trip; the front page is `/page/4`

- **Round trip:** exported with `vendor/bin/dr content:export` into `recipes/insa_site/content`, then imported by a fresh `ddev insa-install`. All of these come back with their translations:
  - the four Canvas pages: component trees, labels, page variant and aliases
  - the ten nodes
  - the 13 menu links
- **What Canvas exports:** pages without component versions; Canvas fills in the active version on import.
- **What core resolves:** menu links to pages are exported with the page's UUID and resolved to the new ID on import. No fallback to configuration is needed.
- **Front page:** `system.site:page.front` is `/page/4`, the form Canvas itself writes ("Set as homepage"). **Superseded by D11.10:** the front page no longer depends on the ID.
  - Core's importer orders content by UUID and dependencies. The three pages that menu links point to come first, so `home` is always the fourth Canvas page created on an install.
  - Two fresh installs gave the same ID, and the home page test fails if that ever changes, for example when the recipe gets another page.

### D11.7 The home and about pages

- **Home**, in the order of the section 2 screen and spec section 4, item 2, with `insa_entity` (no title block; the hero is the `h1`):
  1. hero with the purpose statement as its heading, one sentence above the fold on a 375 px phone
  2. five life-situation cards
  3. featured services
  4. the counselling block
  5. upcoming events
  6. about teaser
  7. latest news
- **Editor-changeable (Annex 7, item 3.7):** every Canvas component is editable. The hero and the life-situation cards are labelled for editors in Canvas's layer list: "Avalehe sõnum (muudetav)" and "Elusündmused (muudetavad kaardid)". `docs/EVALUATOR-GUIDE.md` shows how to change and publish them.
- **Life-situation cards:**
  - Their title, description and icon were copied from the terms' name, `field_card_description` and `field_icon` when the page was built. They are page content from then on, so editors change them in Canvas, not in the vocabulary.
  - Their links go to the service list filtered by key.
- **Links in props:** URL props carry the language prefix (`/et/teenused?…`, `/en/services?…`), so each translation has its own value. Spec section 5 allows language-specific URLs.
- **About** ("Meist", "About INSA", "Об INSA"): hero, text, and a `section` with three teasers in a card grid. "About INSA" is item 6 of the main menu.
- **Translations:** each page's translations have the same tree with the same instance UUIDs and their own texts, the symmetric form Canvas Translate edits.

### D11.8 Minimal sample content (D8.10)

- **Counselling points:** the general counselling line and the Tartu language counselling point.
- **Services:** three featured: the journey's "Eesti keele kursus A2, õhtune, Tartu" (with details, for the accordion), the welcome programme, and counselling for returnees.
- **Events:** three, in 2027 (static content can't be relative to install time; spec section 7).
- **News:** two.
- **All of it is trilingual,** so the home page is complete in every language. Spec section 5 asks this only for the journey's service and its counselling point.
- **Everything is invented:**
  - Email addresses use example.com.
  - Phone numbers start with +372 0, which no Estonian number does.
  - Booking and registration links point to example.com.
- **How they were made:** a generator script validated each node the way the importer will (D11.3). The content was exported to the recipe. Step 13 completes the set.

### D11.9 Done criterion: the home page matches the screen spec

- **Browser tests** (`tests/playwright/tests/canvas-pages.spec.ts`, 11 new):
  - In et, en and ru, the home page:
    - **Header:** five life situations and About, three language links, the contact link.
    - **Main, in order:** the seven regions of the screen spec; the `h1`; the four section headings; 5 cards, 3 services, the counselling block, 3 events, the about teaser and 2 news.
    - **Footer:** life situations, legal links, sample contact.
    - 0 axe violations.
  - At 375 × 667 px the purpose statement ends above the fold in all three languages.
  - A life-situation card leads to the filtered list.
  - In each language, the about page opens from the main menu, and both legal pages open from the footer and show the sample note. All have 0 axe violations.
- **Other new and changed tests:**
  - **Details accordion:** closed, opens, sits between the facts and the next step; 0 axe violations.
  - **Empty state:** has the counselling link.
  - **Keyboard tests (D6.10):** the skip link and the focus ring are now checked on the home page in all three languages.
  - **Content-Security-Policy (D9.4):** checked on the Canvas home and about pages, with no violations.
  - **Sample content:** two older tests assumed only the fixtures existed, related services (step 10) and AJAX filtering (step 9). They now check behaviour instead of counts.
- **Kernel tests:** 28, passing. New: `ModerationImportTest`, `DefaultContentExportTest`, the service details case and the general counselling case.
- **Full suite:** 57 browser tests pass after a fresh `ddev insa-install`. `config:status` is clean, the status report has no errors, and PHPCS and PHPStan report no errors. Screenshots at 375 px and 1440 px were checked by eye.
- **Follow-up for step 14:** spec section 1, item 3.7 is accepted when an editor changes the hero text in Canvas and publishes. Add that as a browser test which changes the text and restores it.

## Decisions after step 11 (2026-11-26)

### D11.10 The front page is set by the home page's alias (user decision, replaces the ID in D11.6)

- **Decision (user):** the front page must not depend on the page's ID. The home page has a stable alias in each language, `/avaleht`, `/home` and `/glavnaya`, and the front page is set by that alias. A test fails if the front page doesn't resolve to the home page.
- **Why the alias alone isn't enough:**
  - Drupal looks an alias up in the language of the request only. With `page.front: /avaleht`, `/en` would look for an English alias `/avaleht` and return "page not found".
  - Canvas recognises its home page only by the page's own path, `/page/N`. It uses that to block deleting the home page and to mark it in its page list.
- **Decision:** `config/sync` stores `page.front: /avaleht`. The config override `FrontPageOverride` in `insa_core` reads that stored value:
  - If it is an alias of the site's default language, the site sees the system path it points to, in every language. Canvas sees it too.
  - Any other value is left as it is, including a page that Canvas's own "Set as homepage" stores.
  - The stored setting never changes, so `config:status` stays clean.
- **Checks:**
  - `FrontPageOverrideTest`: an alias resolves and follows a changed alias; system paths and other languages' aliases stay as stored.
  - Browser tests, in et, en and ru: the front page's canonical link is the home page's alias, and the alias shows the same page.
  - After a fresh install, Canvas reports the home page as its home page and refuses to delete it.

### D11.11 Finding: link and HTML inputs must be stored as mappings

- **Found while adding the aliases:** saving an existing Canvas page failed inside Canvas Translate.
  - Its presave hook (`OutdatedFlagHooks`) extracts every translatable input, and Canvas's extractor (`ComponentInputsTranslatablesExtractor`) received a string where it expected a mapping.
  - The step 11 generator had stored link props (`url`, `link_url`, `booking_url`, `contact_url`) and HTML props (`text`) as bare strings. Canvas's validation accepts that, and the pages render, but Canvas stores such props as mappings: `{uri, options}` and `{value, format: canvas_html_block}`.
  - Every later save of these pages would have failed: an editor's change to the hero (Annex 7, 3.7), a translation in Canvas Translate.
- **Fix:**
  - The four pages were rebuilt with the canonical shapes, under the same UUIDs, so menu links and the recipe still point at them.
  - The two variant inputs (`contact_url`, the footer contact `text`) were converted in place. Their en and ru overrides now translate only the leaf: `uri` or `value`.
- **Checks:**
  - Every input of every page passes Canvas's extractor, and every page saves again.
  - A browser test opens each Canvas page, both page variants and the service template in Canvas Translate's API (en and ru for pages), and fails on any error.
  - The step 14 test for Annex 7, 3.7 will also save a page through the editor.

### D11.12 Approved: D11.3, D11.5 and D11.7 (user, 2026-11-26)

- **D11.3:** the moderation exemption for imported content.
- **D11.5:** exported news dates.
- **D11.7:** the life-situation cards are page content, changed in Canvas. `docs/EVALUATOR-GUIDE.md` says so.

## Step 12: Roles, permissions, workflow, review reports, evaluator account (2026-11-26)

### D12.1 Roles and their permissions (spec section 5; VERIFY of the Canvas permission names) — PENDING TOMER REVIEW

The roles are configuration (`user.role.*`), with Estonian labels and English and Russian translations. A generator script checked every permission name against the site's own list before saving. Permissions by role:

| Role | Permissions (in short) |
| --- | --- |
| `insa_editor` "Toimetaja" | Admin pages, Toolbar, Claro, the component library page. All four node types: create, edit any, delete own, view revisions; view unpublished and latest versions. Workflow: `create_new_draft`, `submit_for_review`. Translations of whatever it may edit (`translate editable entities`). Text formats `basic_html` and Canvas's two. URL aliases. Image media: create, edit and delete own. Canvas: `create canvas_page`, `edit canvas_page`, `administer content templates` |
| `insa_translator` "Tõlkija" | Admin pages, Toolbar, Claro, the component library page. `create` and `update content translations` with the per-bundle translate permissions (four node types, five vocabularies, menu links, image media, Canvas pages): no edit access to any source. Workflow: draft and submit for review. Text formats. Canvas: `translate canvas content` and `edit canvas_page` (D2.10) |
| `insa_publisher` "Avaldaja" | Everything the editor has. Workflow: `publish`, `archive`, `send_back`, `restore`. All revisions. Terms: create and edit in the five vocabularies. Menus (`administer menu`). Canvas: `publish auto-saves`, `administer page template` (the global header and footer), `administer patterns`, `administer folders` |
| `insa_evaluator` "Hindaja" | Everything the publisher has, plus `view insa review reports`, `translate canvas content` and `translate configuration` (D2.9) |
| `administrator` "Administraator" | Administrator role (all permissions); `ddev insa-install` gives it to `admin` |

- **Canvas permissions (spec section 5 VERIFY):**
  - pages: `create`, `edit` and `delete canvas_page`
  - templates: `administer content templates`
  - global regions (page variants): `administer page template`
  - publishing editor changes: `publish auto-saves`
  - patterns and library folders: `administer patterns`, `administer folders`
  - the component list (show or hide components): `administer components`
  - code components: `administer code components`, restricted because it runs JavaScript
- **Choices not spelled out in the spec:**
  - **No one but the administrator deletes others' content or Canvas pages.** Editors and publishers delete only nodes they created. Annex 7, 5.3 asks to view, edit and add, not to delete. Canvas itself refuses to delete the home page.
  - **No one but the administrator gets `administer components`.** The component library is the theme's code; hiding or showing components is administration (D10.7). Managing reusable components (Annex 7, 5.3) is covered by Canvas pages, templates, global regions and patterns.
  - **The publisher, and so the evaluator, may edit menus and terms.** Both are sample content that the evaluator guide tells evaluators where to change. Term keys are protected by their constraints (D9.5).
  - **Editors may change content templates** (spec section 5: "use Canvas on pages and templates"). Their changes stay drafts until a publisher publishes them.

### D12.2 Translators don't translate Canvas configuration (resolves the D2.10 open item) — PENDING TOMER REVIEW

- **The problem:** Canvas Translate checks the config entity's `update` access for the global regions and templates, which means `administer page template` or `administer content templates`. Either one also lets a user change the regions and templates themselves.
- **Decision:** `insa_translator` gets neither, so it translates nodes, terms, menu links, media and Canvas pages, but not the global header and footer or the templates. Those strings are translated by the evaluator and the administrator, who hold `translate canvas content` plus the administer permissions.
- **The D2.1a finding re-checked:** reaching Canvas Translate's config endpoints needs `translate canvas content` **and** one of the two administer permissions. Only `insa_evaluator` and `administrator` hold both. The evaluator can already change these entities directly in Canvas, and the site has no unfiltered text format (D2.11), so the finding's risk (any key accepted, format lock skipped) gives the evaluator nothing new.

### D12.3 Module `insa_review`: four read-only reports, an index page and a toolbar item — PENDING TOMER REVIEW

- **Reports, under the permission `view insa review reports`:**

  | Route | Shows | Reads from |
  | --- | --- | --- |
  | `/admin/reports/insa/content-model` | Content types, vocabularies and media types, each with its fields (label, machine name, type, required, translatable, number of values) | entity bundle info, field definitions |
  | `/admin/reports/insa/modules` | Installed modules and themes: name, machine name, version, origin (core, contributed, made for this site), description | the extension lists |
  | `/admin/reports/insa/roles` | Every role and its permissions, with module and Drupal's "restricted" flag; the rows carry `data-permission` and `data-restricted` for tests | role config, the permission handler |
  | `/admin/reports/insa/config` | Every item of the active configuration, grouped by owner; each item as YAML at `/admin/reports/insa/config/{name}`, with its translations | `config.storage` and its language collections |

- **Read-only:** the module never writes. Each route only reads and renders; unknown configuration names return 404.
- **Additions to the spec:**
  - an index page at `/admin/reports/insa`
  - a top-level toolbar item, "Ülevaated hindajale" ("Review reports"). Core's Reports menu needs `access site reports`, which Drupal marks restricted and the evaluator doesn't have, so the reports can't sit under it.
- **Configuration that may matter:** the config report shows all active configuration. Today it holds no secrets: the hash salt and database settings are in `settings.php`, not in configuration. A future change that puts a secret into configuration would make it visible to evaluators.
- **Tests:** `ReviewReportsTest` (kernel, 5 tests) covers four things: access only with the permission, the content model with its fields, module origins, and restricted permissions in the roles report. It also checks that a config item shows as YAML, that unknown items give 404, and that reading changes nothing.

### D12.4 The evaluator account `hindaja`; its password is generated, never stored — PENDING TOMER REVIEW

- **Locally:** `ddev insa-install` does three things after the sample content is in place:
  - creates `hindaja` (email `hindaja@example.com`) with role `insa_evaluator`
  - gives `admin` the `administrator` role
  - prints the evaluator's password at the end
- **The password:** 20 random letters and digits from `/dev/urandom`, new on every install and stored nowhere (CLAUDE.md: "The evaluator password is generated at deploy time and kept out of the repo").
- **Not config:** the account is a user entity, not configuration or recipe content, so no password hash enters the repository.
- **Deployment (step 17)** creates the account the same way on the public test environment and puts the password only in the submission document (spec section 5).

### D12.5 Test users for the editorial roles

- **Users:** `fixtures/create.php` creates `test_editor`, `test_translator` and `test_publisher`, each with random passwords. `delete.php` removes them, and with them the content they created.
- **Logins:** `global-setup.ts` logs in once as each of them, and as `admin` and `hindaja`, and saves the sessions in `.auth/` (not in git), as D9.8 does for the administrator.

### D12.6 `EvaluatorAccessTest` is a browser test against the installed site — PENDING TOMER REVIEW

- **Spec section 5 says** "Functional test `EvaluatorAccessTest`", which in Drupal usually means a PHPUnit browser test that installs its own site.
- **Why not:** this site is built from `config/sync` plus the recipe's content. A PHPUnit functional test would have to reinstall all of that, a slow and fragile copy of what `ddev insa-install` already does, and CI's PHPUnit job has no web server. The Playwright suite already runs against a full install, in DDEV and in CI's `install` job.
- **What it checks** (`tests/playwright/tests/evaluator-access.spec.ts`, describe block `EvaluatorAccessTest`, logged in as `hindaja`):
  - 200 on the index and the four reports
  - the toolbar item
  - 200 on the Canvas editor for `home`
  - 403 on `/admin/modules`, `/admin/people/permissions`, `/admin/appearance` and `/admin/people`
  - 404 on `/admin/config/development/configuration` (the `config` module isn't installed, D2.9)
  - **from the roles report:** the evaluator's restricted permissions are exactly `translate canvas content` and `translate configuration`, none of spec section 5's eight denied permissions is granted, and the role is the publisher's permissions plus exactly three
- **Role logic in PHP:** the kernel tests of `insa_review` cover the role and report logic.

### D12.7 Bug found: translators saw an empty translation form (from D9.6)

- **Finding:** a user without edit access to the source gets Content Translation's translation-only form. That form hides every top-level form element not marked `#multilingual`. The service form's four group fieldsets (D9.6) weren't marked, so they were hidden with every field inside them, and translators saw only the workflow select.
  - It went unnoticed because administrators get the normal form.
- **Fix:** the groups are marked `#multilingual`. Content Translation still hides untranslatable fields one by one, and empty groups are still hidden after the build.
  - A translator's form now shows exactly the translatable fields: title, summary, the four answers, the next step's label and link, and details.
  - `NodeFormTest` asserts the marker, and the browser test below covers the whole path.

### D12.8 The workflow by role, in the browser (repeats D5.7 as `insa_editor`)

`tests/playwright/tests/editorial-roles.spec.ts` takes one service the whole way:
1. **Editor:** fills the service form, sees only "Mustand" and "Ootab ülevaatust", and submits for review. The service isn't public (403).
2. **Publisher:** publishes it, and the service is public (200).
3. **Translator:**
   - is refused the Estonian edit form (403)
   - opens the Russian translation form, which has no shared fields
   - is offered only a new draft, since the workflow allows nothing else from Published
   - saves the translation
- **Isolation:** the service has a non-"[test]" title and life situation "Osalen ja panustan", so the list tests running in parallel don't see it. It is deleted with `test_editor`.

### D12.9 Text formats always filter HTML (the D2.11 check)

`TextFormatsTest` (unit test) reads every `filter.format.*.yml` in `config/sync` and fails if one has neither `filter_html` nor `filter_html_escape` enabled.

### D12.10 Done criterion: `EvaluatorAccessTest` passes

- **Browser tests:** 69 pass, including the 5 of `EvaluatorAccessTest` and the 3 role tests. Teardown leaves no test content or users behind.
- **Kernel and unit tests:** 36 pass.
- **Linters:** PHPCS and PHPStan report no errors.
- **Fresh install:** `ddev insa-install` creates `hindaja` and assigns the roles; afterwards `config:status` is clean and the status report has no errors.

## Step 13: Sample content and translations (2026-11-26)

### D13.1 The full sample set (spec section 7)

| Type | In the recipe | Languages |
| --- | --- | --- |
| Services | 9 (3 featured) | All in et and en; all but one also in ru |
| Counselling points | 2: the general counselling line; Tartu language counselling | et, en, ru |
| Events | 3, in 2027 | et, en, ru |
| News | 2 | et, en, ru |
| Canvas pages | 4: `home`, `about` and the two legal pages (D11.2) | et, en, ru |
| Images | 6 image media with alt text | et, en, ru |
| Menu links | 13 | et, en, ru |

- **The nine services:**

  | Life situation | Services |
  | --- | --- |
  | "Õpin eesti keelt" (5) | A2 evening course in Tartu (the journey's); A1 in Narva, in person; B1 online, in the evening; B1 intensive in Jõhvi; self-study materials A1–B1 |
  | Arrived | The welcome programme |
  | Returning | Counselling for returnees |
  | Abroad | Online lessons for Estonians abroad (et and en only) |
  | Take part | Volunteering in Pärnu |

  So levels A1, A2 and B1, all five formats and all six cities (including "Veebis") appear.
- **Languages beyond the spec's minimum:** spec section 5 asks only for the home and about pages, the journey's service and its counselling point to be complete in three languages. More is translated:
  - the learning services in Russian, for the journey's Russian-speaking persona
  - everything on the home page, so the home page is complete in every language
- **Everything is invented:** prices, contacts (example.com, phone numbers starting with +372 0) and dates. Events are in 2027, because static content can't have dates relative to the install (spec section 7).
- **Native-speaker review:** all texts are AI drafts awaiting review (`docs/AI-USE.md`).

### D13.2 Six illustrations, drawn by the agent with PHP GD — PENDING TOMER REVIEW

- **Spec:** "self-made or public-domain illustrations with recorded licences". The six PNGs (1200 × 800 px) were drawn by a script with PHP's GD library, in the theme's colours:
  - a book with speech bubbles
  - a suitcase with a location pin
  - a house with a path
  - three people
  - a globe
  - a phone with speech bubbles
- **Licence:** they are the agent's own work for this project, released under **CC0 1.0** (public domain dedication). There are no third-party parts and no fonts or icons in them. Step 15 lists them in `docs/LICENCES.md`.
  - **For review:** whether the team wants to keep AI-made images or replace them with the partner's own.
- **Alt text:** each has Estonian alt text, translated into English and Russian, for example "Joonistus: kolm inimest kõrvuti." The media name and alt are translatable; the file is shared.
- **Files:** they are stored in `public://naidis/` and exported with the recipe, so a fresh install copies them into place.

### D13.3 Where the images appear — PENDING TOMER REVIEW

- **Shown:** the hero of the home page (three people) and of the about page (globe), in every language.
- **Stored but not shown:** the other four are in `field_image` of the three featured services and one news item.
  - Spec section 3 calls `field_image` the "card and hero image", but section 4's `service-card` and `teaser` have no image prop, and the service template has no hero.
  - Showing them needs an optional `image` prop on `service-card` (and on `teaser` for news), and a decision on the template.
  - Not built without that decision, because it changes section 4's component props.
- **Help text:** `field_image`'s help text ("used on the card and in the page header") describes that intended use.

### D13.4 Entity references in Canvas inputs are mappings too

- **Rule:** the hero's image input is stored as `{target_id: …}`. A bare media ID broke Canvas Translate's extractor, as in D11.11.
- **Export:** Canvas exports the reference as the media's UUID (`CANVAS_ENTITY_REFERENCE`) and lists the media and its file as dependencies. Core imports them before the page.
- **Incident while building:** the generator script was run a second time after a failure, and created the six media and six services again. The duplicates were deleted before export (the newer copy of each title), and the images were re-attached by name with an idempotent script. The exported content has no duplicates, as the counts after a fresh install show (D13.6).

### D13.5 No English on the Estonian and Russian pages

- **Scan:** a script read nine public pages in et and ru. It took the visible text plus `alt`, `aria-label`, `title` and `placeholder` attributes, and looked for common English words.
- **Pages:** home, list, filtered empty list, service, counselling point, event, about, legal, 404.
- **Result:** no English. The only hit, "filter", is also Estonian ("Proovi mõni filter eemaldada").

### D13.6 Done criterion: a fresh `ddev insa-install` reproduces the full site

- **After a fresh install:**
  - **Content:** 9 services, 3 events, 2 news items, 2 counselling points, 6 media with their 6 files on disk, 4 Canvas pages and 13 menu links.
  - **Pages:** the home page shows its hero illustration with alt text in each language, and the front page resolves to it (D11.10).
  - **Checks:** `config:status` is clean, and the status report has no errors.
- **New browser tests** (`tests/playwright/tests/sample-content.spec.ts`, 4):
  - nine sample services: at least four under learning, covering A1, A2 and B1, and at least one per other life situation
  - the learning services in Russian
  - hero images with alt text in three languages, actually loading
  - six media in three languages
- **Test isolation:** the sample content made some older tests depend on page size and order.
  - **Service list (12 per page):** it no longer expects every fixture on page one.
  - **Related services:** checked by rule (1–2 other published learning services), not by a particular fixture.
  - **Role test's service:** it carries "[test]" again, so sample counts leave it out.
- **Totals:** 73 browser tests pass, and so do the kernel and unit tests. PHPCS and PHPStan report no errors.

## Step 14: Tests — journey, keyboard, axe on all pages (2026-11-26)

### D14.1 `JourneyTest` is a browser test against the installed site — PENDING TOMER REVIEW

- **Spec section 6** lists `JourneyTest` as a PHPUnit `BrowserTestBase` test: front page → filtered list → service → next-step link present.
- **Historical decision:** as with `EvaluatorAccessTest` (D12.6), the development-machine notes described it as a Playwright test on the installed site, because a PHPUnit functional test would have to rebuild the whole site from `config/sync` and the recipe.
- **Recovery:** the missing browser suite was recreated in `tests/playwright/tests/journey.spec.mjs`, including the journey in all three languages and widths and the newcomer and returnee paths. This file is not the lost implementation.
- **Coverage:** the full journey around it covers far more than the short check.

### D14.2 Finding: core's content import drops translated URL aliases of Pathauto nodes — PENDING TOMER REVIEW

- **Finding:** after a fresh install, nodes had only their Estonian alias. `/ru/uslugi/kurs-estonskogo-yazyka-a2-vecherniy-tartu` returned 404, although the recipe's files held the English and Russian aliases.
  - Canvas pages, which have no Pathauto pattern, kept theirs.
  - The step 13 export had then written `alias: null` for the translations.
- **Fix:**
  - `ddev insa-install` runs `drush pathauto:aliases-generate update canonical_entities:node` after the recipe. Pathauto rebuilds each translation's alias from its pattern: 27 aliases, the same ones the content had when created.
  - The nodes were re-exported, so the recipe holds the aliases again.
  - The journey tests open the Russian and English pages through these aliases.
- **For review:** this is an extra install step beyond spec section 7's list, and needed for the site to work.

### D14.3 The journey in three languages and three widths, and by keyboard

The historical `journey.spec.ts` implementation is unavailable. The recreated
test is `tests/playwright/tests/journey.spec.mjs` and covers the following on
the sample content:

- **Nine runs** (et, ru, en × 375, 834, 1440 px):
  1. **Home:** the "I am learning Estonian" card.
  2. **List:** pre-filtered by life situation, then narrowed to A2, evening, Tartu. The result count, a `role="status"` live region, changes.
  3. **Service:** the summary, then the four fixed sections in order.
  4. **Next step:** the registration link to `https://example.com/a2-tartu`, marked external by an `aria-hidden` icon and the hidden text "avab välise veebilehe" ("opens an external site"), with the Tartu counselling contact below it (phone, email, hours).
  - At 375 px every step passes axe.
- **Three clicks** from the home page to the registration link (spec section 2), in Russian on a phone: card, service, registration. The external site is stubbed.
- **Keyboard only** (Russian): Tab and Enter from the home page to the card, the A2 course and the registration link.
  - Each focused element is on screen (WCAG 2.4.11) and has a focus ring of at least 2 px.
  - Cards draw the ring around the whole card (`:has(:focus-visible)`), which counts.
- **`JourneyTest`** (D14.1) in three languages.
- **The counselling point** passes axe in all three languages.

### D14.4 Axe on all pages of spec section 6

The recreated `tests/playwright/tests/accessibility.spec.mjs` runs axe with
`wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa` and `wcag22aa` on:

| Page | Where it's tested | Languages |
| --- | --- | --- |
| Home | `accessibility.spec.mjs` | et, en, ru |
| Service list, unfiltered, filtered and empty | `accessibility.spec.mjs` | et, en, ru |
| Service detail | `accessibility.spec.mjs` | et, en, ru |
| Counselling point | `accessibility.spec.mjs` | et, en, ru |
| Event | `accessibility.spec.mjs` | et, en, ru |
| About, accessibility statement, privacy notice | `accessibility.spec.mjs` | et, en, ru |

### D14.5 Historical Annex 7, 3.7 editor test (follow-up of D11.9)

- **Historical test:** the unavailable development-machine suite (`canvas-editing.spec.ts`) logged in as `hindaja`, opened the "[test] Canvas page" fixture in the Canvas editor, and selected the hero. It then changed the heading, opened "Review 1 change", selected it and pressed "Publish 1 selected". A visitor then saw the new heading.
- **The fixture** has a hero, a teaser with a link and a formatted text, stored as Canvas stores them (D11.11). Saving it runs the same Canvas Translate code that broke in D11.11.
- **The live home page isn't edited by tests,** because other tests read it in parallel. A manual run on the home page published a changed hero and restored it, and left no draft behind.
- **Recovery scope:** the recreated evaluator test checks access to the Canvas interface and denied administration routes; it does not recreate this editing/publishing test.

### D14.6 Screenshots in `docs/screenshots/`

- **The set:** the journey's four steps in et, ru and en at 375, 834 and 1440 px: 36 PNGs, about 2 MB.
- **How they're made:** the recreated suite writes these files when run with `SCREENSHOTS=1 npx playwright test tests/journey.spec.mjs -g "journey /"`. It uses the installed sample content and creates no test fixtures.
- **Where they're used:** `docs/USER-JOURNEY.md` (step 15) uses the 375 px ones.

### D14.7 Finding: "Email" stayed English on Russian pages

- **Finding:** the contact block's label "Email" comes from Drupal's Russian community translation, which leaves it in English. The step 13 scan (D13.5) didn't look for that word.
- **Fix:** the template now asks for "Email" in the context "contact channel", which only the theme's `.po` files translate: "E-post", "Эл. почта".
- **Re-scan:** the scan's word list now also covers email, phone, booking, hours, languages and paging words. The nine pages in et and ru are clean.

### D14.8 Lighthouse score not recorded — open for a person

- **Spec section 6** asks for a Lighthouse accessibility score.
- **Why it's open:** running Lighthouse needs the `lighthouse` npm package, fetched and run with `npx`. That action was refused in this agent session, and the agent didn't work around the refusal.
- **To do:** a person runs it, for example inside DDEV:

  `CHROME_PATH=/opt/ms-playwright/chromium-1254/chrome-linux64/chrome npx lighthouse@12.2.1 http://localhost/et --only-categories=accessibility --chrome-flags="--headless=new --no-sandbox"`

  Then they record the scores in `docs/ACCESSIBILITY.md` (step 15 prepares the table).
- **Status:** the axe gate is met. The Lighthouse part of that row is open.

### D14.9 One unexplained install failure — PENDING TOMER REVIEW

- **What happened:** one of eight fresh `ddev insa-install` runs during step 14 stopped with a Views error while building block definitions: `Call to a member function getContextDefinition() on null` in `ArgumentPluginBase::getContextDefinition()`, called from `ViewsBlock` derivatives.
  - The install aborted before the alias step, so the evaluator account and the test fixtures were missing.
  - The next five runs, including three in a row to look for flakiness, all succeeded.
- **Likely cause:** the error comes from the argument validator plugin of the `insa_services` "related" block, which has contextual filters. Its configuration uses the default validator ("none"), so a `NULL` plugin points to an ordering effect while the recipe applies, not to the view's configuration. It wasn't reproduced, so it isn't fixed.
- **Risk:** a CI run may fail occasionally. If it recurs, give both contextual filters an explicit `validate: {type: none}` in the view, and capture the full log.

### D14.10 Done criterion: all gates of spec section 6

| Gate | Result |
| --- | --- |
| PHPCS (`Drupal`, `DrupalPractice`) | 0 errors |
| PHPStan level 6 | 0 errors |
| PHPUnit unit and kernel | 36 tests pass, including `TranslationNoticeTest` and the review report tests |
| Functional: `EvaluatorAccessTest`, `JourneyTest` | Pass, as browser tests (D12.6, D14.1) |
| End to end: journey in et, ru, en at 375, 834, 1440 px; keyboard-only run; screenshots in `docs/screenshots/` | Pass; 36 screenshots |
| Accessibility: axe on home, list (filtered and empty), service, counselling point in three languages | 0 violations (D14.4) |
| Accessibility: Lighthouse score recorded | **Open** (D14.8) |
| Config: `drush config:status` after install | No differences |

- **Totals:** 89 browser tests pass after a fresh install.
- **Status report:** no errors.
- **Open:** the Lighthouse score, and the manual accessibility check, which spec section 6 leaves to a person.

## Step 15: Documentation (2026-11-26)

### D15.1 The deliverables of spec section 7

| Deliverable | Status |
| --- | --- |
| Public site URL | For people: hosting and deployment (step 17) |
| Admin URL, evaluator username and password | For people: at deployment. The username is `hindaja`, and the password is generated there (D12.4) |
| Repository URL and read access for the authority | For people: no GitHub repository yet |
| Start-up guide and local environment (`README.md`) | Done. Requirements, the three commands, URLs, local accounts, checks, screenshots, layout and an index of `docs/` |
| Solution description (outside the repository) | For people. Material: `docs/`; AI share in `docs/AI-USE.md` |
| Accessibility check results (`docs/ACCESSIBILITY.md`) | Done for the automated part. The Lighthouse scores and the manual check table are for a person (D14.8) |
| Third-party software and licences (`docs/LICENCES.md`) | Done. Generated from `composer licenses` (98 site packages, 85 development packages), plus the theme's assets, the translations, the sample images and the test tools. All are compatible with GPL-2.0-or-later |
| Short evaluator guide (`docs/EVALUATOR-GUIDE.md`) | Done, except the public URLs (step 17). Covers the account, the roles, a short tour, the Annex 7, 3.7 walkthrough, the restrictions and why, and the known limitations |

Also done:
- **`docs/USER-JOURNEY.md`:** each step of the journey with the user's need, decision, answering element and a 375 px screenshot.
- **`docs/PRE-EXISTING.md`:** no pre-existing FatFish components.
- **`docs/STATUS.md`:** the summary for review.
- **Completed:** `docs/DESIGN.md` (20 components, the illustrations), `docs/MODULES.md` (the install profile, `insa_review`) and `docs/AI-USE.md` (summary of the AI share).

### D15.2 Done criterion

The deliverables checklist of spec section 7 is complete, except the items that need people: public URL, credentials, repository, solution description, and the manual accessibility check with the Lighthouse scores. `docs/STATUS.md` lists them.

## Decisions after step 15 (2026-11-26)

### D15.3 The Content-Security-Policy allows Cloudflare's injected scripts (user decision)

- **Found on the public test environment:** Cloudflare, in front of the site, injects two scripts that the strict policy of D9.4 blocked, with errors in the browser console:
  - JavaScript Detections (bot protection): an inline script
  - Web Analytics: the beacon from `static.cloudflareinsights.com`
- **Decision (user):** keep Cloudflare's bot protection and analytics on, and allow their scripts in the policy, without `'unsafe-inline'`.
- **How**, following Cloudflare's documentation:
  - **Nonce:** `script-src` gets a nonce. Cloudflare reads the nonce from the response header and adds it to the inline script it injects. Its other files load from `/cdn-cgi/challenge-platform/` on the site's own domain, which `'self'` already allows.
  - **Analytics host:** `script-src` gets `https://static.cloudflareinsights.com`. With automatic setup, the beacon reports to `/cdn-cgi/rum` on the site's own domain, which `connect-src 'self'` allows.
- **The page cache:** Drupal's page cache stores responses with their headers, so a nonce set in the response would be the same for every visitor until the cache clears.
  - The subscriber writes a placeholder instead: `'nonce-insa-csp-nonce'`.
  - The middleware `CspNonce` (priority 250, outside the page cache at 200) replaces it with 18 random bytes, base64-encoded, on every response, cached or not.
  - The site's own scripts are files, so they don't need the nonce.
- **Unchanged:** the Canvas editor and admin pages still get no policy.
- **Checks:**
  - `SecurityHeadersTest` covers the policy and a fresh nonce on every response.
  - A browser test fetches a page twice, once from the page cache, and gets two different nonces. The public-page test checks the policy's form.
- **Privacy notice:** the sample text says the site uses no tracking cookies. Cloudflare Web Analytics sets no cookies, so that holds. The real notice should name Cloudflare as the service that handles traffic and analytics.

## Design pass: TEDI components and patterns (2026-11-29)

### D16.1 Align the theme with TEDI's components and page patterns (Annex 7, section 4)

- **Task (user):** align the visual design with Annex 7, section 4 and with TEDI: not only its tokens but its components and patterns. No decoration; consistency and justified choices.
- **Gap analysis first:** `docs/DESIGN-GAPS.md`, written before any change, compares every component and page pattern with TEDI Core 6.14.0 and TEDI React 21.0.0 (source at the release tags; Storybook 10.5.10). TEDI's Zeroheight pages render with JavaScript and couldn't be read by machine, so values come from TEDI's code.
- **Main gaps found:**
  - **Page:** a white page, while TEDI puts white surfaces on a grey page (#F0F0F2). The focus ring was 3 px with a 2 px gap (TEDI: 2 px, 1 px).
  - **Header:** one row with blue underlined links; TEDI has a top bar, a main row with a shadow, and a blue top navigation.
  - **Footer:** brand blue without section headings; TEDI's is #34394C with bold headings.
  - **Components:** cards had an 8 px radius and a strong grey border (TEDI: 4 px, light border, white); buttons were square-ish and bold (TEDI: pill, regular weight, 44 px on phones); there was no secondary button; the accordion, alerts, tags, breadcrumb and form fields differed from TEDI's states and sizes; the breadcrumb had no short version on phones.
- **What changed:** the CSS of 15 components: all but `card-grid`, `page-title`, `service-facts` and `text`, which follow TEDI through the shared tokens, and `page-frame`, which `css/layout.css` styles. Also the Twig of `site-header`, `page-frame` and `breadcrumb`, and the base styles. New tokens are listed in `DESIGN-GAPS.md`, each with its TEDI source. No prop or slot changed, so Canvas components and their stored inputs are unchanged.
- **Change from the plan during implementation:** the gap analysis planned the navigation in the header's main row, next to the site name. With the six Russian labels it didn't fit beside the site name at 1200 px. The navigation became a third row instead, TEDI's blue top navigation bar, which is also a TEDI pattern. `DESIGN-GAPS.md` records the change.
- **`page-frame`:** the header is no longer wrapped in the page container, so the header's bars span the full width; `site-header` sets its own containers.
- **`site-footer` keeps its own dark surface**, so it renders the same in the component library as on the page. The first attempt took the surface from `page-frame`'s footer, and axe caught white text on grey in the library.
- **Footer section headings:** the two footer menu blocks show their titles (`label_display: visible`) in both page variants. The titles were already translated (`Elusündmused`, `Õiguslik teave`, and their en and ru labels), and the visible `h2` also names each `nav` landmark.
- **Deviations from TEDI, each for a reader's need** (`DESIGN.md`, "Deviations from TEDI"): the visible "Menüü" label; all three language names instead of a dropdown; a 16 px side margin on phones (TEDI: 8 px); the spec's breakpoints; the browser's `select`; no empty-state illustration; `open_in_new` for external links; the hero as a light-blue TEDI card. The header shadow's alpha colour is assumed black.
- **The empty state's heading** stays an `h2` element, for the page's heading order, with TEDI's `h3` look.
- **The short breadcrumb hides the other items with `display: none`.** Screen readers on phones get the same short trail as sighted readers, as in TEDI; the site name still links home.

### D16.2 Verification of the design pass

- **New test `focus.a11y.spec.ts`:** tabs through the home page, the filtered and the empty service list, a service and a counselling point at 375, 834 and 1440 px, opening the mobile menu on the way. For every focused element (23 to 38 per page) it checks that it is on screen and that the ring is at least 2 px with at least 3:1 against the adjacent colours (spec section 6). It recognises the three ring styles: outline, card outline, and TEDI's field ring.
- **Long text, stricter:** the component library's Russian text is now at least 47% longer than each example (it was one fixed sentence), and the check runs at 320 px too (WCAG reflow). Besides page-level scrolling, it now fails when any element reaches outside its component or is clipped by an `overflow: hidden` container. Deliberately breaking a card (wider than its box; `overflow: hidden` with `nowrap` text) made it fail, so it isn't vacuous.
- **New test:** below 48rem the breadcrumb shows only the parent link with the back arrow; from 48rem the full trail.
- **Results after a fresh `ddev insa-install`:** Playwright 108 tests passed, axe 0 violations; `drush config:status` clean; status report with no warnings or errors; PHPCS and PHPStan 0 errors; PHPUnit 37 tests passed.
  - The first status report call logged "Failed to retrieve security advisory data" (a drupal.org feed request). A second call didn't, and the feed answered from the container, so it was a transient network error.
- **Historical screenshots:** before and after, in `docs/screenshots/design/` (`before-*` and `after-*`): home, filtered service list, empty state, service, counselling point and the mobile menu open, in et and ru, at 375 and 1440 px. The original `tests/playwright/scripts/design-screenshots.mjs` was not recovered.

### D16.3 Lighter page, rounder corners, a photo in the home hero (user decisions)

- **Asked by the user:**
  - a lighter grey behind the main content
  - rounded corners like those on terviseportaal.ee
  - a real person's photo instead of the home hero illustration
- **The reference:** the photo request pointed to a reference that didn't arrive with the message. The next message named terviseportaal.ee, whose home hero is a portrait of a smiling woman, so that was taken as the reference.
- **Page background:** `tedi-neutral-200` (#F9F9F9), one step lighter than TEDI's default page (`tedi-neutral-300`). Every contrast ratio on the page rises: body text 16.64:1, links 6.67:1, the focus ring 6.67:1. White cards are 1.05:1 against it, their light border 1.23:1; card edges were already decorative.
- **Corners, measured on terviseportaal.ee** in a browser at 1440 and 375 px (computed `border-radius`). That site is TEHIK's and is built with TEDI.
  - Content cards: 12 px. Our cards, the hero, the filter panel, the empty state, the accordion and notices now use 12 px (`--insa-radius-card`, `tedi-dimensions-07`; TEDI's radius scale has 8 and 16 px, not 12).
  - Buttons and the select field: pill-shaped. Our buttons already were; single-line fields and selects now are too, with 16 px inline padding so the text and the select arrow clear the rounded ends. Textareas get 12 px.
  - Icon backgrounds: circles. Our life-situation icons now are (TEDI's own `icon-background-radius` is the pill radius too).
  - Images: 4 px. Our hero image keeps 4 px.
  - Kept at 4 px: tags, so they don't look like buttons; the skip link and the editing tabs.
- **The photo:** "Business Woman" by Direct Media on StockSnap, CC0 1.0, found through Openverse's CC0 filter. A smiling woman with people talking behind her, which suits an integration organisation.
  - **Licence:** CC0 is compatible with the project's GPL-2.0-or-later rule. Unsplash and Pexels were not used: their own licences add restrictions.
  - **Size:** StockSnap's pages sit behind a Cloudflare challenge, so only its 960 × 640 CDN version could be fetched. That is enough for the hero's image column (about 490 px wide at 1440 px), though slightly soft on 2× screens.
  - **Processing:** re-encoded as a progressive JPEG (59 KB) from a fresh image, so no EXIF or other metadata is carried over.
  - **In the recipe:** the file entity and the media entity keep their UUIDs, so the home Canvas page needs no change. The file is now `kogukond.jpg` (the media name "Kogukond", community, still fits). New alt text in three languages; the Estonian one is listed for native-speaker review in `docs/AI-USE.md`.
  - **Risk:** StockSnap doesn't state whether a model release exists. For a public-sector site, a photo of the partner's own with the person's written consent is safer before launch. Recorded in `docs/STATUS.md`.
- **Tests:** the sample-content test checks the new alt texts. After a fresh `ddev insa-install`, all 108 Playwright tests pass, including axe, the focus test and the long-text check.
- **Screenshots updated:** the 36 journey screenshots in `docs/screenshots/` and the 24 `after-*` screenshots in `docs/screenshots/design/`. The `before-*` screenshots still show the site before the design pass.

### D16.4 The documented journey with live URLs; screenshots from DDEV (user decision)

- **Asked by the user:** prove the journey "I am learning Estonian" (Annex 7, item 3.11 and section 4). Each step gives the need, the decision point, the answering element, the URL on https://insa.fatfish.dev and a 375 px screenshot from the live site. Step 1 is shown in three languages. Add the newcomer's and the returnee's journeys, a tested journey and an evaluator click path.
- **Blocked:** Cloudflare's bot protection on insa.fatfish.dev answers every automated client with a challenge (HTTP 403, `cf-mitigated: challenge`, "Just a moment…"): `curl`, and also headless Chromium, which didn't pass it in 8 seconds. It wasn't worked around. On Cloudflare's Free plan, Bot Fight Mode can't be skipped with a WAF rule.
- **Decision (user):** take the screenshots from DDEV.
  - The historical notes say the screenshots came from a fresh local DDEV install. The deployed commit and equivalence of its source to this repository could not be verified after the development machine became unavailable.
  - `docs/USER-JOURNEY.md` says so.
- The original `scripts/journey-screenshots.mjs` is not present in the repository and was not recreated.
  - Then opens every other path the docs give (12 paths) and checks the documented heading or link.
  - It stops with a clear message when it gets a Cloudflare challenge, so it can run against the live site once automated access is allowed.
- **Historical tests (`journey.spec.ts`):**
  - Each run of the full journey (et, ru, en at 375, 834 and 1440 px) now ends by following the registration link to the provider's page. Before, it only checked the link's address.
  - New tests walk Samir's (newcomer, en) and Kaia's (returnee, et) journeys from the home card to the next step.
- **Personas:** Samir and Kaia are new, written for this document. Their journeys use existing sample content: "Welcome programme for newcomers", which ends at an external registration, and "Nõustamine Eestisse naasjatele", which ends at the counselling line.
- **Risk for the evaluation:** the same protection turns away automated checkers the authority might point at the live site, such as WAVE's online checker, the W3C validator or PageSpeed Insights (Lighthouse). Ordinary browsers aren't affected. Whether to relax it during the evaluation is the user's decision; recorded in `docs/STATUS.md`.
