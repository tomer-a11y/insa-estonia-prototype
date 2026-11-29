# Evaluator guide

- **The public test environment:** https://insa.fatfish.dev
- **Logging in:** https://insa.fatfish.dev/et/user/login

## Your account

- **Username:** `hindaja`. **Password:** in the submission document. It is generated when the test environment is set up, and is never stored in the code repository.
- **Log in** at `/user/login` (`/et/user/login`). The administration pages open in Drupal's Claro theme, in Estonian; switch to English or Russian with the `/en` or `/ru` prefix.
- **Role:** `insa_evaluator` ("Hindaja"). It is the publisher role, which can create, edit, translate and publish content and change Canvas pages, templates and the global header and footer, plus four read-only reports and two translation permissions (below).

The account covers the capabilities Annex 7, section 5.3 asks for:

| Annex 7, 5.3 | How the account provides it |
| --- | --- |
| View and edit sample content | Edit permissions for all content types |
| Add new sample content | Create permissions for all content types |
| Add and edit translations | Content translation permissions; Canvas Translate for Canvas pages; configuration translation |
| Manage reusable components | Canvas editing of pages, content templates and the global header and footer |
| View content types and their fields | Read-only report at `/admin/reports/insa/content-model` |
| View the list of modules used | Read-only report at `/admin/reports/insa/modules` |
| View user roles and permissions | Read-only report at `/admin/reports/insa/roles` |
| Review the configuration | Read-only report at `/admin/reports/insa/config` |

The four reports are under **Ülevaated hindajale** (Review reports) in the administration toolbar. They only show information and change nothing.

### The other roles

The site has the editorial roles of an organisation like the authority's. You can see each role's permissions in the roles report.

| Role | Can |
| --- | --- |
| Toimetaja (`insa_editor`) | Create and edit all content, including translations; submit it for review; edit Canvas pages and templates as drafts |
| Tõlkija (`insa_translator`) | Add and edit translations of content, without editing the Estonian original; translate Canvas pages |
| Avaldaja (`insa_publisher`) | Everything an editor can, plus publish, archive and send back content; publish Canvas changes; edit the global header and footer, menus and terms |
| Hindaja (`insa_evaluator`) | Everything a publisher can, plus the reports and the translation of Canvas pages and configuration |
| Administraator (`administrator`) | Everything; not given to evaluators |

New content and changes go through the workflow Draft → Needs review → Published. Even the administrator can't publish a draft without the review step.

## A short tour

| To see | Go to |
| --- | --- |
| The site as a visitor: the home page, the life situations, the service list | `/et` (or `/ru`, `/en`) |
| The documented journey "I am learning Estonian" | `docs/USER-JOURNEY.md`, and the click path in "Try the journey yourself" below |
| All content: services, events, counselling points, news | **Sisu** (Content), `/et/admin/content` |
| Canvas pages (home, about, legal pages) | **Sisu › Pages**, `/et/admin/content/pages`; open one in Canvas |
| The content templates (service, counselling point, event) | The Canvas editor, `/canvas`, under **Templates** |
| The global header and footer (page variants "INSA – vaikimisi" and "INSA – sisu") | In Canvas, open a page; in **Page data**, **Page template** has an **Edit template** link |
| Translations of Canvas pages, templates and the header and footer | Canvas Translate, `/canvas/app/canvas_translate` |
| Translations of other content | The **Tõlge** (Translate) tab of a service, event, term or menu link |
| The workflow | Edit a service: **Salvesta kui** offers Draft and Needs review; publishing happens from Needs review |
| Content types, modules, roles and configuration | **Ülevaated hindajale** (Review reports) in the toolbar, `/et/admin/reports/insa` |

## Try the journey yourself

The documented journey "I am learning Estonian" (`docs/USER-JOURNEY.md`), as a click path on the public site. It takes three clicks; steps 3 and 4 are optional narrowing. It works the same with the keyboard alone (Tab and Enter) and on a phone.

1. Open https://insa.fatfish.dev/ru (or https://insa.fatfish.dev/et, https://insa.fatfish.dev/en).
2. Click the card **"Я учу эстонский язык"** ("Õpin eesti keelt", "I am learning Estonian"). The service list opens, already filtered by that life situation: https://insa.fatfish.dev/ru/uslugi?life_situation=learning
3. Optional: choose **A2** under the language level, **Вечерний** under the format and **Тарту** under the city.
4. Optional: click **"Показать услуги"**. One service remains: https://insa.fatfish.dev/ru/uslugi?life_situation=learning&level=a2&format=evening&city=tartu
5. Click **"Курс эстонского языка A2, вечерний, Тарту"**. The service page answers four fixed questions in order: who it is for, what you get, the cost, what to do now. https://insa.fatfish.dev/ru/uslugi/kurs-estonskogo-yazyka-a2-vecherniy-tartu
6. Click **"Зарегистрироваться на курс"**, the page's one primary button. It opens the course provider's registration page; in the sample content that is https://example.com/a2-tartu. The Tartu counselling contact is right below the button: https://insa.fatfish.dev/ru/konsultatsii/yazykovaya-konsultaciya-v-tartu

The same path in Estonian ends at https://insa.fatfish.dev/et/teenused/eesti-keele-kursus-a2-ohtune-tartu, and in English at https://insa.fatfish.dev/en/services/estonian-course-a2-evening-tartu.

Two shorter journeys go through the same structure:
- **A newcomer:** https://insa.fatfish.dev/en → **"I have arrived in Estonia"** → **"Welcome programme for newcomers"** → **"Register for the programme"**
- **A returnee:** https://insa.fatfish.dev/et → **"Tulen Eestisse tagasi"** → **"Nõustamine Eestisse naasjatele"** → **"Võta ühendust nõustajaga"**, which leads to the counselling line: https://insa.fatfish.dev/et/noustamine/noustamise-infoliin

## Try it: change the home page (Annex 7, 3.7)

1. Go to **Content › Pages** (`/admin/content/pages`) and open **Avaleht** in Canvas.
2. In the layer list, select **Avalehe sõnum (muudetav)** (the hero) or a card under **Elusündmused (muudetavad kaardid)**.
3. Change the heading or text in the panel on the right, then **Publish**. The front page shows the change straight away.
4. To change the English or Russian version, use Canvas Translate on the same page.

Every component on the page can be changed the same way.

**Change the life-situation cards in Canvas, not in the vocabulary.** The card texts and icons were copied from the "Elusündmus" terms when the home page was built, and are now part of the page. Editing a term under **Structure › Taxonomy** changes it in the service filter and in service breadcrumbs, but not the cards on the home page, and not the menu links, which are edited under **Structure › Menus**. To change a card, edit it in Canvas as above (docs/DECISIONS.md, D11.7).

## What this account cannot do, and why

Annex 7, section 5.3 says:

> Turvalisuse tagamiseks ei pea avalikus testkeskkonnas võimaldama hankijale juurdepääsu toimingutele, mis võimaldavad keskkonna või serveri kahjustamist. Sellised piirangud tuleb dokumentatsioonis kirjeldada.

(For security, the public test environment need not give the contracting authority access to operations that could damage the environment or server. Such restrictions must be described in the documentation.)

The account therefore **cannot**:

- install or uninstall modules (`administer modules`) or themes (`administer themes`)
- change roles and permissions (`administer permissions`) or manage user accounts (`administer users`)
- change site-wide settings (`administer site configuration`)
- import or synchronise configuration (`synchronize configuration`, `import configuration`)
- run software updates (`administer software updates`)
- use any other permission Drupal marks as restricted, with the two exceptions below

These actions change the code that runs, the accounts and permissions that protect the site, or the site's configuration as a whole. Getting them wrong could break the environment during evaluation. Four read-only reports (above) replace the core pages that need these permissions, so you can still inspect the content model, modules, roles and configuration.

### Two restricted permissions the account does have

| Permission | Why it's granted |
| --- | --- |
| `translate canvas content` | The home page and the other Canvas pages are Canvas content. Adding and editing their translations, as Annex 7, 5.3 requires, is only possible with this permission. |
| `translate configuration` | The global header and footer and the content templates are Canvas configuration, and translating them needs this permission. So do menu names and other site texts. The menu links themselves are content, translated like nodes (D10.6). |

Drupal marks both as restricted. They change translated content and configuration text, not code, installed modules, accounts or server state. The site has no unfiltered text format, so translated text can't add scripts.

An automated test (`EvaluatorAccessTest`) checks that the evaluator role holds no other restricted permission, and that the pages for modules, permissions and configuration synchronisation can't be reached.

## Known limitations

- **The Canvas editor is mostly in English, even when the interface language is Estonian.** Drupal Canvas, the page builder, has few Estonian interface translations upstream. Site content, the public pages and the Drupal administration screens are translated.
- **"No source edits" isn't technically enforced for translators on Canvas pages.** Canvas Translate requires edit access to the page itself, so a translator can also edit the Estonian source in the Canvas editor. For other content, translators can only add and edit translations.
