# Prototype build specification — Tender 316507 sample work (Drupal Canvas)

Nov 26, 2026 · @Tomer

Technical specification for Claude Code to build the sample website required by Annex 7 of Integratsiooni Sihtasutus (INSA) tender 316507: a service-based home page on Drupal 11, composed in Drupal Canvas from reusable Single Directory Components. The site implements the "I am learning Estonian" user journey described in our offer's solution description. Annex 7 itself is the acceptance authority; where this spec and Annex 7 differ, Annex 7 wins.

## 0. How to use this spec

Rules for the implementing agent:

1. Build in the order of section 8. Finish each step's done criteria before starting the next, and commit after each step with a message naming the step.
2. Everything is reproducible from the repository: no manual configuration that is not exported to `config/sync` or created by the site recipe.
3. Prefer Drupal core and Canvas over contributed modules. Add a contributed module only when this spec names it, and record the reason in `docs/MODULES.md`.
4. Never use paid or licence-restricted components. All code is GPL-2.0-or-later compatible.
5. All custom machine names start with `insa_` or sit in the `insa` theme. No other client, brand or project name appears in code, config or field names.
6. Where this spec says **VERIFY**, check the installed version's actual behaviour or permission names before implementing, and note the result in `docs/DECISIONS.md`.
7. UI strings in code are in English and translatable (`t()`, `|t`, SDC `title`/`description`). Sample content is in Estonian first.

## 1. Scope and requirement traceability

In scope: the minimum public interface, content model, administration, multilingual setup and Canvas composition needed for one complete journey, plus the documentation Annex 7 requires. Out of scope: production hardening, the full INSA content set, PESA/TARA integrations (only their data shape is modelled), and a production-grade permission model.

| # | Annex 7 requirement | Implementation | Acceptance check |
| --- | --- | --- | --- |
| 3.1 | Working service-based home page | Canvas Page `home` set as front page | `/et` renders life-situation cards, featured services, counselling block, about teaser, news |
| 3.2 | Mobile, tablet, desktop layouts | Theme breakpoints 0 / 768 / 1200 px | Playwright screenshots at 375, 834, 1440 px with no horizontal scroll |
| 3.3 | At least one service detail view | `node:service` rendered by a Canvas content template | `/et/teenused/<slug>` shows the four fixed questions and next step |
| 3.4 | At least one list view | View `insa_services` page display with exposed filters | `/et/teenused?life_situation=…&level=…&city=…` filters results |
| 3.5 | Main and mobile navigation | Menu `main` in Canvas global header region; SDC `site-header` with disclosure menu | Keyboard-operable on all breakpoints |
| 3.6 | Language selection, multilingual management | et (default), en, ru; Content and Config Translation; Canvas Translate | Language switcher works; home and one service complete in all three languages |
| 3.7 | Editor-changeable content block | Canvas components on the home page with editable props | Editor changes hero text in Canvas and publishes |
| 3.8 | Reusable component | SDC library in section 4, each used in at least two places | `service-card` on home and list; `contact-block` on home and service |
| 3.9 | Working Drupal admin for content and home components | Canvas editor and node forms | Evaluator account edits home components and services |
| 3.10 | Sample content | Site recipe with default content (section 7) | Fresh install shows the full journey |
| 3.11 | One documented user journey | "I am learning Estonian" (section 2) | `docs/USER-JOURNEY.md` with a screenshot per step |
| 5.2 | Public test environment | Hosted instance, frozen after the deadline | URL, admin URL, credentials and short guide in `docs/EVALUATOR-GUIDE.md` |
| 5.3 | Evaluator account capabilities | Role `insa_evaluator` plus read-only reports module | Section 5 |
| 5.4 | Repository contents | Section 7 layout | Checklist in section 7 passes |
| 5.5 | Local run without our help | DDEV, one command | `ddev start && ddev insa-install` on a clean machine |
| 6 | Accessibility results, licence list, AI share | `docs/ACCESSIBILITY.md`, `docs/LICENCES.md`, `docs/AI-USE.md` | Files present and complete |

## 1A. Stack and architecture

### Stack

| Layer | Choice | Notes |
| --- | --- | --- |
| Core | Drupal 11, latest supported minor (11.3 or later) | Must be security-supported on the submission date |
| PHP / DB | PHP 8.3, MariaDB 10.11 | Match DDEV defaults; **VERIFY** against the hosting target |
| Page building | `drupal/canvas` ^1.2 | Home page, content template for services, global regions |
| Translation UI for Canvas | `drupal/canvas_translate` | Canvas content needs a translation UI; core Content Translation's UI does not cover component trees. Not covered by Drupal's security advisory policy: record this in `docs/DECISIONS.md` |
| Components | Single Directory Components in theme `insa` | Twig + CSS + minimal vanilla JS; no front-end build step required to run |
| Local env | DDEV | Custom command `ddev insa-install` |
| Quality | PHPCS (Drupal, DrupalPractice), PHPStan level 6, PHPUnit, Playwright + `@axe-core/playwright` | Run in CI (GitHub Actions) |

Modules to enable: core `language`, `content_translation`, `config_translation`, `locale`, `content_moderation`, `workflows`, `views`, `views_ui`, `taxonomy`, `menu_ui`, `path`, `media`, `media_library`, `responsive_image`, `options`, `link`, `telephone`, `datetime`, `datetime_range`; contributed `canvas`, `canvas_translate`, `pathauto`. Custom: `insa_core`, `insa_review`. Anything else needs a reason in `docs/MODULES.md`.

### How a page is assembled

| Route | Owner | Rendering |
| --- | --- | --- |
| `/` (front) | Canvas Page `home` | Component tree of SDCs and block components, editable in Canvas |
| `/teenused/{slug}` | Node type `service` | Canvas content template for `node.service`, SDC props mapped to node fields |
| `/teenused` | View `insa_services`, page display | Views rows rendered with SDC `service-card` via the theme |
| `/noustamine/{slug}` | Node type `counselling_point` | Canvas content template |
| `/sundmused/{slug}` | Node type `event` | Canvas content template (simple) |
| `/meist` | Canvas Page `about` | Component tree |
| Header and footer on every page | Canvas global regions | SDCs `site-header`, `site-footer`, block components for menu, language switcher and translation notice |

**VERIFY** that the installed Canvas version supports content templates for nodes and global regions. If content templates are unavailable, render `node.service` through a Twig template that includes the same SDCs, and record it as a decision.

### Why Canvas and SDC

Write this rationale into `docs/DECISIONS.md`, because the evaluators score the justification of architecture choices:

- One component library serves editors and developers: the same SDC appears in Canvas, in content templates and in Views output, so there is no duplicated markup.
- Editors compose and edit the home page visually but only from approved, accessible components, which keeps TEDI consistency.
- Canvas translations are symmetric: every language shares one component tree and only translatable inputs differ, so a page cannot drift into different layouts per language.
- Structured content (services, events, counselling points) stays in fields, so it can later be imported from PESA and reused in lists and filters; Canvas handles presentation only.
- The existing site uses Layout Builder. Canvas is Drupal's maintained successor for visual building, and the SDC library can also render inside Layout Builder during a gradual migration.

## 2. User journey, routes and screens

### Documented journey: "I am learning Estonian"

Persona: Olga, 34, Tartu, Russian speaker, Estonian at A2, searching on a phone. Goal: find an evening Estonian course near home and know how to register. Target: three clicks from the home page to the registration link, all keyboard-operable.

1. **Home (`/et`, `/ru`, `/en`).** Olga selects the life-situation card "Õpin eesti keelt" (ru "Я учу эстонский язык", en "I am learning Estonian").
2. **Service list (`/teenused?life_situation={tid}`).** Pre-filtered by life situation. She narrows by level A2, format "evening" and city Tartu; the result count updates.
3. **Service detail (`/teenused/{slug}`).** Summary, then four fixed sections in this order: who it is for, what you get, cost, what to do now.
4. **Next step.** Primary button to the external registration URL, marked external (icon + visually hidden text "opens an external site"). Below it, the counselling contact block with phone, e-mail and hours.

`docs/USER-JOURNEY.md` must record, per step: the user need, the decision point, the screen element that answers it, and a screenshot at 375 px.

### URL patterns

Language prefixes `et`, `en`, `ru`; Estonian is also served at `/` without redirect loops (**VERIFY** language negotiation: URL prefix first, then default). Pathauto patterns per language:

| Entity | et | en | ru |
| --- | --- | --- | --- |
| Service | `teenused/[node:title]` | `services/[node:title]` | `uslugi/[node:title]` |
| Event | `sundmused/[node:title]` | `events/[node:title]` | `sobytiya/[node:title]` |
| Counselling point | `noustamine/[node:title]` | `counselling/[node:title]` | `konsultatsii/[node:title]` |
| Services list (view path) | `teenused` | `services` | `uslugi` |

Cyrillic titles transliterate to Latin in aliases (Pathauto transliteration on).

### Screens

| Screen | Regions top to bottom | Components |
| --- | --- | --- |
| Home | header; hero with purpose statement; life-situation cards (5); featured services (3); counselling block; upcoming events (3); about teaser; news (2); footer | `site-header`, `hero`, `card-grid` + `life-situation-card`, `section` + Views block `insa_services:featured`, `contact-block`, Views block `insa_events:upcoming`, `teaser`, Views block `insa_news:latest`, `site-footer` |
| Service list | header; page title + intro; filter bar (life situation, level, format, city); result count (live region); service cards; empty state with counselling link; footer | `page-title`, Views exposed form themed as `filter-bar`, `service-card`, `empty-state`, `contact-block` |
| Service detail | header; breadcrumb; title; summary; four fixed sections; next-step box; counselling block; related services (2); footer | `breadcrumb`, `page-title`, `service-facts`, `next-step`, `contact-block`, `service-card` |
| Counselling point | header; title; channels; hours; languages; footer | `page-title`, `contact-block` |
| About | header; text; teaser cards; footer | `text`, `card-grid`, `teaser` |

The home page must state the site's purpose in one sentence above the fold on mobile (Annex 7, section 4: "understands the purpose of the website").

### Navigation

Main menu (`main`), translated per language:

1. I have arrived in Estonia
2. I am learning Estonian
3. I am returning to Estonia
4. Estonians abroad
5. Take part
6. About INSA

Items 1–5 link to the services list pre-filtered by life situation. On widths below 1200 px the menu collapses to a disclosure button (`aria-expanded`, `aria-controls`, focus moves into the panel, Escape closes and returns focus). The language switcher and a "Contact" link stay visible in the header at every width. The footer repeats the five life-situation links. Breadcrumbs on service pages: Home › {first life situation} › {service}.

## 3. Content model

All node types and vocabularies are translatable. A field is translatable unless the table says "shared" (same value in all languages). All text fields use the `basic_html` format unless noted.

### Node type `service`

| Field | Type | Card. | Req. | Transl. | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | core | 1 | yes | yes | Service name |
| `field_summary` | string\_long, max 300 chars | 1 | yes | yes | Two-sentence summary for cards and page lead |
| `field_audience_text` | text\_long | 1 | yes | yes | "Who it is for" |
| `field_benefit_text` | text\_long | 1 | yes | yes | "What you get" |
| `field_cost` | string | 1 | yes | yes | "Cost", e.g. "Tasuta" / "Free" |
| `field_next_step_label` | string | 1 | yes | yes | Button text |
| `field_next_step_url` | link, external allowed | 1 | yes | yes | Registration or action URL |
| `field_next_step_type` | list\_string: `register`, `apply`, `contact`, `read` | 1 | yes | shared | Drives button icon and external marker |
| `field_details` | text\_long | 1 | no | yes | Extra detail, shown in an accordion |
| `field_target_group` | entity\_reference → `target_group` | ∞ | yes | shared | Facet and breadcrumb |
| `field_life_situation` | entity\_reference → `life_situation` | ∞ | yes | shared | Facet, breadcrumb, home cards |
| `field_language_level` | entity\_reference → `language_level` | ∞ | no | shared | Facet |
| `field_format` | entity\_reference → `service_format` | ∞ | no | shared | Facet |
| `field_city` | entity\_reference → `city` | ∞ | no | shared | Facet |
| `field_counselling_point` | entity\_reference → node `counselling_point` | 1 | yes | shared | Contact block on the page |
| `field_image` | entity\_reference → media `image` | 1 | no | shared | Card and hero image; alt text required |
| `field_featured` | boolean | 1 | no | shared | Featured on home |

The life situation and target group fields are required by design: audience-based entry points only work if content is tagged in the data model.

### Node type `event`

| Field | Type | Card. | Req. | Transl. | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | core | 1 | yes | yes | Event name |
| `field_date` | daterange | 1 | yes | shared | Start and end |
| `field_venue` | string | 1 | yes | yes | Venue name and address |
| `field_event_language` | list\_string: `et`, `en`, `ru`, `other` | ∞ | yes | shared | Language of the event |
| `field_pesa_id` | string | 1 | no | shared | External ID; matches the current Event Importer's source key |
| `field_registration_url` | link | 1 | no | yes | Registration |
| `field_summary` | string\_long | 1 | yes | yes | Card text |
| `field_target_group` | entity\_reference → `target_group` | ∞ | no | shared | Filter |
| `field_city` | entity\_reference → `city` | 1 | no | shared | Filter |

### Node type `counselling_point`

| Field | Type | Card. | Req. | Transl. | Purpose |
| --- | --- | --- | --- | --- | --- |
| `title` | core | 1 | yes | yes | e.g. "Kohanemisnõustamine" |
| `field_phone` | telephone | 1 | no | shared | Tel link |
| `field_email` | email | 1 | no | shared | Mailto link |
| `field_booking_url` | link | 1 | no | yes | Book a meeting |
| `field_hours` | string\_long | 1 | yes | yes | Opening hours, plain text |
| `field_service_languages` | list\_string: `et`, `en`, `ru`, `uk` | ∞ | yes | shared | Languages served |
| `field_city` | entity\_reference → `city` | ∞ | no | shared | Location |

### Node type `news`

`title`, `field_summary`, `body`, `field_image`, `field_target_group`. Used only for the home news teaser.

### Canvas Pages

`home` (front page) and `about`. No other Canvas Pages are required.

### Vocabularies and seed terms

Term names are translated in all three languages. Machine names of terms are stable keys stored in `field_key` (string, shared) so code and tests never depend on term IDs.

| Vocabulary | Seed terms (`field_key`: et / en / ru) |
| --- | --- |
| `life_situation` | `arrived`: Saabusin Eestisse / I have arrived in Estonia / Я приехал(а) в Эстонию · `learning`: Õpin eesti keelt / I am learning Estonian / Я учу эстонский язык · `returning`: Tulen Eestisse tagasi / I am returning to Estonia / Я возвращаюсь в Эстонию · `abroad`: Eestlased välismaal / Estonians abroad / Эстонцы за рубежом · `take_part`: Osalen ja panustan / Take part / Участвую и вношу вклад |
| `target_group` | `newcomer`, `resident_other_language`, `returnee`, `estonian_abroad`, `estonian_speaker` |
| `language_level` | `a1`, `a2`, `b1`, `b2`, `c1` (names are the level codes in all languages) |
| `service_format` | `in_person`, `online`, `evening`, `intensive`, `self_study` |
| `city` | `tallinn`, `tartu`, `narva`, `johvi`, `parnu`, `online` |

`life_situation` also has `field_card_description` (string, translatable, max 120 chars) and `field_icon` (list\_string from the theme's icon set, shared) for the home cards.

All Russian and English seed strings are drafts; the Estonian partner reviews every string before submission (section 7).

## 4. Component library and Canvas setup

### SDC conventions

- Location: `web/themes/custom/insa/components/{name}/` with `{name}.component.yml`, `{name}.twig`, `{name}.css`, optional `{name}.js`, and a `README.md` describing usage.
- Every component has a `name`, a plain-language `description` (Canvas shows it to editors), a `group` for the Canvas library (`Layout`, `Navigation`, `Content`, `Services`, `Contact`), and props with `title`, JSON-schema type and `examples`. Required props must have an example. **VERIFY** which prop schemas the installed Canvas version accepts, and adapt shapes (for example images and links) to what it can map to fields.
- Names say what a component does for the reader, not how it is laid out: `service-card`, not `card-3col`.
- No component hard-codes text. Visible strings are props or Twig `|t` strings.
- CSS uses only the theme's design tokens (section 6) and logical properties (`margin-inline-start`), so a future RTL or long-text case needs no rewrite.
- JavaScript only where interaction requires it (`site-header` disclosure, `accordion`); vanilla, behaviours via `Drupal.behaviors`, no framework.

### Components

| Component | Purpose | Props | Slots | Used in |
| --- | --- | --- | --- | --- |
| `site-header` | Logo, main nav, language switcher, contact link, mobile disclosure | `contact_url` (uri), `contact_label` | `navigation`, `language` | Global header region |
| `site-footer` | Life-situation links, contact, legal links | `org_name`, `address` | `links`, `contact` | Global footer region |
| `hero` | Page purpose statement | `heading`, `text`, `image` (optional) | `actions` | Home, About |
| `section` | Titled wrapper with optional "see all" link | `heading`, `heading_level` (enum 2–3), `link_label`, `link_url` | `content` | Home (all blocks) |
| `card-grid` | Responsive 1/2/3-column grid | `columns` (enum 2, 3) | `items` | Home, About |
| `life-situation-card` | Entry card into a life situation | `title`, `description`, `icon` (enum), `url` | — | Home, footer variant |
| `service-card` | Service teaser | `title`, `summary`, `url`, `cost`, `tags` (array of strings) | — | Home featured, list, related services |
| `service-facts` | The four fixed sections | `audience`, `benefit`, `cost`, `details` (optional) | — | Service template |
| `next-step` | Primary action box | `label`, `url`, `type` (enum register/apply/contact/read), `is_external` (bool) | — | Service template |
| `contact-block` | Counselling channels | `heading`, `phone`, `email`, `booking_url`, `hours`, `languages` | — | Home, service template, counselling template |
| `teaser` | Generic text + link card | `heading`, `text`, `url`, `link_label` | — | Home about teaser, About |
| `event-card` | Upcoming event | `title`, `date_text`, `venue`, `url`, `language_badges` | — | Home events block |
| `accordion` | Disclosure for details and FAQ | `heading`, `open` (bool) | `content` | Service template |
| `page-title` | H1 plus optional lead | `title`, `lead` | — | All templates |
| `breadcrumb` | Trail | `items` (array of label/url) | — | Service template |
| `filter-bar` | Styling wrapper for the Views exposed form | `result_count_label` | `filters` | Service list |
| `empty-state` | No results, with counselling link | `heading`, `text` | `actions` | Service list |
| `translation-notice` | "This page is not available in your language" with link to Estonian | `message`, `link_label`, `link_url` | — | Global region, rendered by block plugin |
| `text` | Rich text for editors | `text` (HTML) | — | About, home |

Each of `service-card`, `contact-block`, `section`, `card-grid` and `hero` must appear in at least two places, so reuse is visible to the evaluators.

### Canvas configuration

1. **Global regions.** Header region: `site-header` with the system menu block (`main`) in its `navigation` slot and the language switcher block in its `language` slot. Below it, the `insa_translation_notice` block. Footer region: `site-footer`.
2. **Home page.** Canvas Page `home` built from: `hero`; `section` → `card-grid` → five `life-situation-card`; `section` → Views block `insa_services:featured`; `contact-block` (props filled with the general counselling line); `section` → Views block `insa_events:upcoming`; `teaser`; `section` → Views block `insa_news:latest`. Mark the hero and the life-situation cards as editor-changeable (they are the Annex 7 item 3.7 demonstration).
3. **Service content template.** For `node.service`: `breadcrumb`, `page-title` (title, summary), `service-facts` mapped to the three text fields and cost, `accordion` with `field_details`, `next-step` mapped to the three next-step fields, `contact-block` mapped to fields of the referenced counselling point, `section` with Views block `insa_services:related` (same life situation, excluding current node). **VERIFY** that Canvas can map props to fields of a referenced entity; if not, add a computed field or a small block plugin in `insa_core` and record it.
4. **Counselling point and event templates.** Simple templates with `page-title` and `contact-block` / `event-card` layout.
5. **Library hygiene.** Hide from the Canvas library any core or contributed component editors should not use, so the library shows only the `insa` set and the needed blocks.

### Views

| View | Display | Contents | Settings |
| --- | --- | --- | --- |
| `insa_services` | page `/teenused` | Published services in current language | Exposed filters: life situation, language level, format, city (all optional, `field_key` values in URLs if feasible, else term IDs); AJAX on; result summary in an `aria-live="polite"` region; row = `service-card` |
| `insa_services` | block `featured` | `field_featured` = true, 3 items | Row = `service-card` |
| `insa_services` | block `related` | Contextual: current node's life situation, exclude current | 2 items |
| `insa_events` | block `upcoming` | Date ≥ today, 3 items, sorted ascending | Row = `event-card` |
| `insa_news` | block `latest` | 2 items | Row = `teaser` |

Every view filters on "Translation language = Interface text language selected for page" and renders in that language, so lists never mix languages.

## 5. Multilingual, roles and the evaluator account

### Languages

- Languages: Estonian `et` (default, site and content), English `en`, Russian `ru`.
- Negotiation: URL prefix, then site default. Language switcher block shows native names (Eesti, English, Русский) with `lang` attributes on each link.
- Translatable: all four node types, the three Canvas Pages' component trees (`home`, `about`, global regions, content templates via config translation), all vocabularies, menu `main`, Views titles and labels, block labels.
- Interface: import core and contributed translations for `et` and `ru` with `locale` (`drush locale:check && drush locale:update`); theme and custom module strings get `.po` files in `translations/` committed to the repo.
- Canvas translations are symmetric (one component tree, per-language inputs). Mark only text props as translatable; URLs, enums and booleans are shared unless a URL is language-specific (for example `next_step_url`).

Minimum multilingual content (Annex 7, section 4): the home page, the `about` page, the full journey's service ("Eesti keele kursus A2, õhtune, Tartu") and its counselling point are complete in et, en and ru. Other sample content is Estonian, with English where helpful.

### Missing translation behaviour

Drupal and Canvas fall back to the source language when a translation is missing. That fallback mixes languages, which the 2025 analysis flagged. Implement in `insa_core`:

- Block plugin `insa_translation_notice`, placed in the Canvas header region. On an entity route, if the current entity has no translation in the current interface language, render the `translation-notice` SDC: "This page is not available in English. Read it in Estonian." (localised), with a link to the et version. Otherwise render nothing (cacheable per route, language and entity).
- In Views, the language filter (section 4) hides untranslated items instead of showing fallbacks.
- On Canvas pages, each untranslated component input falls back to the source; editors see this in Canvas Translate's side-by-side view. Document this behaviour in `docs/DECISIONS.md`.

Kernel test: `TranslationNoticeTest` covers translated, untranslated and non-entity routes.

### Editorial roles and workflow

Content moderation workflow `editorial` on all node types: Draft → Needs review → Published, plus Archived.

| Role | Machine name | Can |
| --- | --- | --- |
| Editor | `insa_editor` | Create and edit all node types in all languages; use Canvas on pages and templates; transition Draft → Needs review |
| Translator | `insa_translator` | Create and edit translations only (no source edits); use Canvas Translate |
| Publisher | `insa_publisher` | Everything Editor can, plus Needs review → Published and Published → Archived; publish Canvas changes |
| Administrator | `administrator` | Full access; not given to evaluators |

At build time, list the real permission machine names with `drush role:perm:list` / the Permissions page and write the final grants to config. **VERIFY** Canvas permission names (for example for editing pages, templates and the component library) and map them to the capabilities above.

### Evaluator account (Annex 7, 5.3)

Role `insa_evaluator` = `insa_publisher` plus the read-only reports below. One account per evaluator is not needed; create user `hindaja` with a strong generated password stored only in the submission document.

| Annex 7, 5.3 capability | How it is met |
| --- | --- |
| View and edit sample content | Node edit permissions, all types |
| Add new sample content | Node create permissions, all types |
| Add and edit translations | Translation permissions, Canvas Translate |
| Manage reusable components | Canvas edit permissions for pages, templates and global regions (**VERIFY** names) |
| View content types and their fields | Read-only report `/admin/reports/insa/content-model` |
| View the list of modules used | Read-only report `/admin/reports/insa/modules` |
| View user roles and permissions | Read-only report `/admin/reports/insa/roles` |
| Review the configuration | Read-only report `/admin/reports/insa/config` (single-item viewer of active config as YAML) |

Why custom reports: core's pages for content types, fields, modules and permissions require permissions that also allow changing them (`administer content types`, `administer modules`, `administer permissions`). Module `insa_review` adds four routes under `/admin/reports/insa/*`, guarded by a new permission `view insa review reports`, that only read and render data (field definitions, `extension.list.module`, role configs, `config.storage`). It never writes.

The evaluator role must NOT have: `administer modules`, `administer themes`, `administer permissions`, `administer users`, `administer site configuration`, `synchronize configuration`, `import configuration`, `administer software updates`, or any permission marked restricted. `docs/EVALUATOR-GUIDE.md` lists these restrictions and why, as Annex 7, 5.3 requires.

Functional test `EvaluatorAccessTest` logs in as `insa_evaluator`, asserts 200 on each report and on Canvas edit for `home`, and 403 on `/admin/modules`, `/admin/people/permissions` and `/admin/config/development/configuration`.

## 6. Theme, accessibility and testing

### Theme `insa`

- Base: `base theme: false` (no Classy/Stable dependency); starterkit not required. Twig templates only for what SDCs cannot cover (page, html, field wrappers, Views exposed form).
- Design tokens as CSS custom properties in `css/tokens.css`: colour, type scale, spacing, radius, focus ring, breakpoints. Follow TEDI design-system principles. **VERIFY** current TEDI guidance and tokens before setting values; until then use placeholders that already meet WCAG 2.2 AA contrast, and record the source of every final value in `docs/DESIGN.md`.
- Breakpoints: `sm` 0, `md` 768 px, `lg` 1200 px. Mobile first.
- Typography: one family with full Latin Extended and Cyrillic coverage, self-hosted (no external font CDN); body 16–18 px, line length ≤ 75 characters, line height ≥ 1.5.
- Long strings: every component is checked with Russian strings about 30% longer than Estonian and with a 40-character unbroken word; text wraps, never overflows or truncates without an accessible full value.
- Icons: inline SVG sprite in the theme, `aria-hidden="true"` when decorative; external links get icon plus visually hidden text.
- Print stylesheet is not required.

`docs/DESIGN.md` justifies colours, typography, hierarchy and component choices (Annex 7, section 4 asks for this).

### Accessibility (WCAG 2.2 AA, applicable criteria)

- One `h1` per page; headings never skip levels; `section` takes `heading_level`.
- Landmarks: `header`, `nav` (labelled "Main" and "Breadcrumb"), `main`, `footer`; skip link to `main` as the first focusable element.
- Visible focus on every interactive element, ≥ 2 px, contrast ≥ 3:1 against adjacent colours; focus not obscured by sticky header (2.4.11).
- Target size ≥ 24 × 24 px (2.5.8).
- Filters: labelled controls, grouped with `fieldset`/`legend`; result count announced via `aria-live="polite"`; works without JavaScript. The submit button is always kept: no filtering on change, because a select changes on every arrow key, which would re-filter the list mid-choice (WCAG 3.2.2 On Input; DECISIONS.md D8.3). While an AJAX request runs, the button is disabled and shown de-emphasised.
- Images: alt text required on the media field; decorative images get empty alt.
- `lang` attribute on `html` per page and on language switcher links.
- No content conveyed by colour alone.

### Automated quality checks

| Check | Tool | Gate |
| --- | --- | --- |
| Coding standards | PHPCS with `Drupal` and `DrupalPractice` on `web/modules/custom` and `web/themes/custom` | Zero errors |
| Static analysis | PHPStan level 6 with `mglaman/phpstan-drupal` | Zero errors |
| Unit and kernel | PHPUnit: `TranslationNoticeTest`, review report services | Pass |
| Functional | PHPUnit `BrowserTestBase`: `EvaluatorAccessTest`, `JourneyTest` (front page → filtered list → service → next-step link present) | Pass |
| End to end | Playwright: journey in et, ru, en at 375, 834, 1440 px; keyboard-only run of the journey; screenshots saved to `docs/screenshots/` | Pass |
| Accessibility | `@axe-core/playwright` on home, list (filtered and empty), service detail, counselling point, in all three languages | Zero violations at `wcag2a`, `wcag2aa`, `wcag21aa`, `wcag22aa`; Lighthouse accessibility score recorded |
| Config | `drush config:status` after install | No differences |

CI: GitHub Actions workflow `ci.yml` runs on every push to `master`. One DDEV job performs a fresh `ddev insa-install`, PHPCS, PHPStan, PHPUnit, Playwright and axe, and writes exact test totals to the job summary.

### Accessibility report

`docs/ACCESSIBILITY.md` holds what Annex 7, section 6 asks for: a summary of axe and Lighthouse results per page and language, the main issues found and how each was fixed, and a manual check table (keyboard navigation, visible focus, heading structure, form fields, alternative texts) with pass/fail and notes per page. The manual check is done by a person, not by the agent; the agent prepares the table and the test pages.

## 7. Repository, installation, sample content and deliverables

### Repository layout

```
.
├── .ddev/
│   ├── config.yaml
│   └── commands/web/insa-install     # one-command install
├── .github/workflows/ci.yml
├── composer.json
├── composer.lock
├── config/sync/                       # full exported config
├── recipes/insa_site/                 # site recipe + default content
│   ├── recipe.yml
│   └── content/                       # exported entities incl. translations
├── web/
│   ├── modules/custom/insa_core/
│   ├── modules/custom/insa_review/
│   └── themes/custom/insa/
│       ├── components/                # SDC library
│       ├── css/tokens.css
│       └── translations/              # et.po, ru.po
├── tests/playwright/
├── translations/                      # core and contrib .po files for et and ru, read locally by Locale (DECISIONS.md, D3.4)
├── docs/
│   ├── DECISIONS.md   MODULES.md   DESIGN.md
│   ├── USER-JOURNEY.md   ACCESSIBILITY.md
│   ├── EVALUATOR-GUIDE.md   LICENCES.md   AI-USE.md
│   ├── PRE-EXISTING.md
│   └── screenshots/
├── phpcs.xml.dist   phpstan.neon.dist
└── README.md
```

The Annex 7, 5.4 checklist this layout satisfies: Drupal project source, custom modules and theme, dependency description, `composer.json`, `composer.lock`, exported configuration, installation and start-up guide, a way to recreate sample content, and local environment settings.

### Installation

`ddev insa-install` runs, in order: `composer install`; `drush site:install --existing-config` (or minimal profile plus recipe, whichever installs cleanly — record the choice); apply `recipes/insa_site` to create sample content; import interface translations; rebuild caches; print the admin login link and the evaluator credentials for local use. Target: a clean machine with DDEV installed reaches a working site with `git clone`, `ddev start`, `ddev insa-install`, nothing else.

Sample content is exported with Drupal core's default content export (Drupal 11.3+, which Canvas integrates with) into `recipes/insa_site/content`, including translations and Canvas component trees. **VERIFY** that Canvas Pages and content templates round-trip through export and import; if they do not, ship them as config and record it.

`README.md` covers: requirements (DDEV, Docker), the three commands, URLs, local credentials, how to run tests, and a pointer to `docs/`.

### Pre-existing components

If any code comes from FatFish's earlier projects (for example CI templates or DDEV commands), list each file or directory in `docs/PRE-EXISTING.md` and mark it with a header comment `Pre-existing FatFish component, not created for this task.` Annex 7, 5.4 requires this separation.

### Sample content

All sample content is clearly invented for demonstration; no real prices, dates or contacts. Estonian is the source language.

| Type | Count | Notes |
| --- | --- | --- |
| Services | 9 | At least 4 under "learning" across A1–B1, formats and cities, including the journey's "Eesti keele kursus A2, õhtune, Tartu" (trilingual); at least 1 per other life situation; 3 featured |
| Counselling points | 2 | General counselling line; Tartu language counselling (trilingual) |
| Events | 3 | Future dates relative to install time is not possible in static content: set dates in 2027 and note it |
| News | 2 | Short |
| Canvas Pages | 2 | `home`, `about`, both trilingual |
| Media | 6 images | Self-made or public-domain illustrations with recorded licences and Estonian alt text |

The agent drafts Estonian, English and Russian copy in plain language (short sentences, the four fixed service questions). A native Estonian speaker from the partner team and a native Russian speaker review and correct all copy before submission; record this in `docs/AI-USE.md`.

### Hosting the public test environment

Deploy target: \[hosting to be decided by FatFish\]. Provide `scripts/deploy.sh` that builds from a git tag, installs or updates, and imports config. HTTPS required. Configure the security headers the 2025 analysis found missing (HSTS, Content-Security-Policy, Referrer-Policy, Permissions-Policy) at the web-server or `insa_core` response-subscriber level, and verify with a headers check.

Freeze: at the submission deadline, create the git tag `submission-316507`, deploy exactly that tag, disable code deploys, and keep server and database logs for at least four months. Annex 7, 5.2 forbids changes after the deadline without written permission and allows the authority to request logs or version history.

### Deliverables for submission (Annex 7, section 6)

- [ ] Public site URL
- [ ] Admin URL, evaluator username and password
- [ ] Repository URL and read access for the authority
- [ ] Start-up guide and local environment description (`README.md`)
- [ ] Solution description, up to 10 pages, including AI use and its estimated share (written outside the repo, from `docs/`)
- [ ] Accessibility check results (`docs/ACCESSIBILITY.md`)
- [ ] Third-party software and licences (`docs/LICENCES.md`, generated from `composer licenses` plus fonts, icons and images)
- [ ] Short evaluator guide (`docs/EVALUATOR-GUIDE.md`)

## 8. Build plan

Work through the steps in order. Each ends with a commit and its done criteria met.

| # | Step | Done when |
| --- | --- | --- |
| 1 | Scaffold: `drupal/recommended-project`, DDEV, `phpcs.xml.dist`, `phpstan.neon.dist`, CI skeleton, README stub | `ddev start` serves a Drupal 11 install; CI runs green on an empty custom directory |
| 2 | Install `canvas`, `canvas_translate`, `pathauto` and the core modules in section 1A; record versions and **VERIFY** results in `docs/DECISIONS.md` | Canvas editor opens on a test page; versions recorded |
| 3 | Languages et/en/ru, negotiation, interface translations, language switcher | `/et`, `/en`, `/ru` respond; switcher works |
| 4 | Vocabularies with `field_key` and seed terms in three languages | Terms exist with stable keys; config exported |
| 5 | Node types and fields (section 3), form displays grouped in the order editors think (summary, the four questions, next step, tagging), content moderation workflow | Editor can create a service; config exported |
| 6 | Theme `insa`: tokens, base styles, page templates, skip link, landmarks | Empty pages pass axe |
| 7 | SDC library (section 4) with README per component; check each in isolation on a hidden style-guide route `/insa/components` (admin only) | Every component renders with example props; axe clean on the style guide |
| 8 | Views (section 4) with SDC row output, language filters, AJAX filters and live result count | Filtered list works with and without JavaScript |
| 9 | `insa_core`: translation notice block, security-header subscriber, any field-mapping helpers Canvas needs | Kernel tests pass |
| 10 | Canvas: global regions, content templates for service, counselling point and event; library hygiene | A service node renders fully through its template |
| 11 | Canvas Page `home` and `about`; set front page | Home matches the screen spec in section 2 |
| 12 | Roles, permissions, workflow, `insa_review` reports, evaluator role and user | `EvaluatorAccessTest` passes |
| 13 | Sample content and translations; export to `recipes/insa_site/content` | Fresh `ddev insa-install` reproduces the full site |
| 14 | Tests: `JourneyTest`, Playwright journey in three languages and three widths, axe on all pages | All gates in section 6 pass |
| 15 | Docs: all files in `docs/`, screenshots, licences, AI-use log | Section 7 deliverables checklist complete, except items needing people |
| 16 | Clean-machine test: fresh clone on a machine without prior setup | Install succeeds with the README only |
| 17 | Deploy to the public test environment; evaluator login check; headers check | Public URL and admin work for `hindaja` |

Keep `docs/AI-USE.md` up to date during every step: what the agent generated, what a person reviewed or changed, and a running estimate of the AI share. Annex 7, section 6 requires the share to be stated in the solution description.

## 9. Risks and open questions

| Risk or question | Impact | Mitigation |
| --- | --- | --- |
| Canvas Translate is not covered by Drupal's security advisory policy | Evaluators may question a dependency without security coverage | Pin the version, review its code, explain in `docs/DECISIONS.md`; fallback is TMGMT with its local translator |
| Canvas may not map props to fields of referenced entities (contact block on services) | Service template incomplete | Computed field or block plugin in `insa_core` (section 4, step 3) |
| Canvas default content export of component trees | Sample content not reproducible | Ship Canvas Pages as config if needed (section 7) |
| Canvas falls back to the source language per component | Mixed-language pages | Translation notice block; complete translations for the trilingual pages; document behaviour |
| TEDI tokens and current guidance not yet confirmed | Visual criterion and justification | Designer confirms tokens before step 6; placeholders meet contrast meanwhile |
| Hosting target not chosen | Step 17 blocked | FatFish decides by step 13 |
| Native-speaker review of et and ru copy | Content quality judged by evaluators | Partner and a Russian native speaker review before step 17 |
| Freeze after the deadline | Disqualification risk if the site changes | Tag, disable deploys, keep logs (section 7) |
