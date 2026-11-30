# Accessibility check

Annex 7, section 6 asks for automated accessibility results, the main issues
found, and a proportionate manual check. This is evidence for the sample, not a
full WCAG 2.2 AA audit.

## Scope and method

- **Date:** 29 November 2026.
- **Environment:** live site, [insa.fatfish.dev](https://insa.fatfish.dev).
  The checked-out source commit is `11e0008808b8f4ba3cb5bc9cf91391648d9ca292`;
  the live deployment's commit could not be independently verified.
- **Browser:** Chromium 150.0.7871.250, through the VS Code Playwright browser
  integration.
- **Axe:** axe-core 4.14.1, loaded from cdnjs with the page's CSP nonce.
- **Rule tags:** `wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa`, `wcag22aa`.
- **Viewports:** 375 × 844 and 1440 × 900 CSS pixels.
- **Coverage:** 10 page states × 3 languages (et, en, ru) × 2 widths = 60
  checks. All 60 requests returned HTTP 200.
- **Counting:** violations and incomplete are axe result rules; passes is the
  axe pass-rule count for that page state, language and width.

## 1. Automated results

### axe

Across all 60 checks, axe reported **0 violations**, **0 incomplete (needs
review) rules**, and **1,482 passes**. Each cell below is
`violations / incomplete / passes`.

| Page | Language | 375 px | 1440 px |
| --- | --- | --- | --- |
| Home | et | 0 / 0 / 25 | 0 / 0 / 24 |
| Home | en | 0 / 0 / 25 | 0 / 0 / 24 |
| Home | ru | 0 / 0 / 25 | 0 / 0 / 24 |
| Service list, unfiltered | et | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, unfiltered | en | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, unfiltered | ru | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, filtered (`life_situation=arrived`) | et | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, filtered (`life_situation=arrived`) | en | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, filtered (`life_situation=arrived`) | ru | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, empty (`level=c1`) | et | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, empty (`level=c1`) | en | 0 / 0 / 27 | 0 / 0 / 26 |
| Service list, empty (`level=c1`) | ru | 0 / 0 / 27 | 0 / 0 / 26 |
| Service page (A2 Tartu course) | et | 0 / 0 / 25 | 0 / 0 / 24 |
| Service page (A2 Tartu course) | en | 0 / 0 / 25 | 0 / 0 / 24 |
| Service page (A2 Tartu course) | ru | 0 / 0 / 25 | 0 / 0 / 24 |
| Counselling point | et | 0 / 0 / 24 | 0 / 0 / 22 |
| Counselling point | en | 0 / 0 / 24 | 0 / 0 / 22 |
| Counselling point | ru | 0 / 0 / 24 | 0 / 0 / 22 |
| Event (Estonian conversation club) | et | 0 / 0 / 24 | 0 / 0 / 22 |
| Event (Estonian conversation club) | en | 0 / 0 / 24 | 0 / 0 / 22 |
| Event (Estonian conversation club) | ru | 0 / 0 / 24 | 0 / 0 / 22 |
| About | et | 0 / 0 / 25 | 0 / 0 / 24 |
| About | en | 0 / 0 / 25 | 0 / 0 / 24 |
| About | ru | 0 / 0 / 25 | 0 / 0 / 24 |
| Accessibility statement | et | 0 / 0 / 25 | 0 / 0 / 23 |
| Accessibility statement | en | 0 / 0 / 25 | 0 / 0 / 23 |
| Accessibility statement | ru | 0 / 0 / 25 | 0 / 0 / 23 |
| Privacy notice | et | 0 / 0 / 25 | 0 / 0 / 23 |
| Privacy notice | en | 0 / 0 / 25 | 0 / 0 / 23 |
| Privacy notice | ru | 0 / 0 / 25 | 0 / 0 / 23 |

### Lighthouse

**Not run.** DDEV and its Chromium image are not available in this environment
(`ddev` is not installed and the checkout has no `.ddev` directory). Therefore
there are no Lighthouse scores or failing audits to report, and no below-100
accessibility audits could be classified as real issues or false positives.
Lighthouse 13.6.0 was identified as the current npm package version during
preparation, but it was not installed or executed.

The requested runs are mobile and desktop for the home page, filtered service
list, and service page in Estonian and Russian:

| Page | Language | Preset | Accessibility | Performance | Best Practices | SEO |
| --- | --- | --- | --- | --- | --- | --- |
| Home | et | Mobile | Not run | Not run | Not run | Not run |
| Home | ru | Mobile | Not run | Not run | Not run | Not run |
| Filtered service list | et | Mobile | Not run | Not run | Not run | Not run |
| Filtered service list | ru | Mobile | Not run | Not run | Not run | Not run |
| Service page | et | Mobile | Not run | Not run | Not run | Not run |
| Service page | ru | Mobile | Not run | Not run | Not run | Not run |
| Home | et | Desktop | Not run | Not run | Not run | Not run |
| Home | ru | Desktop | Not run | Not run | Not run | Not run |
| Filtered service list | et | Desktop | Not run | Not run | Not run | Not run |
| Filtered service list | ru | Desktop | Not run | Not run | Not run | Not run |
| Service page | et | Desktop | Not run | Not run | Not run | Not run |
| Service page | ru | Desktop | Not run | Not run | Not run | Not run |

### Full test suite

The local server did not run Docker or DDEV. The environment and tests were
recreated on 30 November 2026. A fresh install and full hosted CI run passed on
30 November 2026 ([GitHub Actions run 10](https://github.com/tomer-a11y/insa-estonia-prototype/actions/runs/46361321904),
commit `8f5d1272e45152d4c142018bc61a290a07f8d7e1):

| Tool | Result |
| --- | --- |
| PHPCS | 34 files, 0 errors, 0 warnings |
| PHPStan, level 6 | 0 errors |
| PHPUnit | 37 total, 37 passed, 0 failed, 0 skipped |
| Playwright | 76 total, 76 passed, 0 failed, 0 skipped |

The historical 26 November results in `docs/STATUS.md` are not presented as
this rerun or as current counts.

## 2. Main issues found and fixed

The live axe run found no violations or needs-review cases. No site behaviour
was changed for this task. The following issues were found and fixed during
earlier implementation work; this list is retained as context, not as findings
from the 29 November run.

| Issue | Found by | Fix | Decision |
| --- | --- | --- | --- |
| Long words and long Russian strings overflowed at 375 px | Component library test | `overflow-wrap: anywhere` on text | D7.5 |
| A skip-link test failed where a form autofocused a field | Keyboard test | Tests use pages without autofocus; from step 11 the home page | D6.10 |
| English example text could appear on Estonian pages when a component slot was empty | Canvas rendering review | Removed slot examples and moved demo content out of Canvas's reach | D10.8 |
| An empty `<ul>` was announced when a counselling point had no contact links | Rendered-page review | Render the list only when it has items | D10.3 |
| A section heading could stand alone when its list was empty | Review | Render the section only when it has content | D10.2 |
| Headings were stripped from rich text in Canvas | Rendered legal pages | Render each heading as a section with its own `h2` | D11.2 |
| “Email” stayed English on Russian pages | Journey screenshots | Give the label its own translation context | D14.7 |
| Two footer menus were read as one list | Screenshot review | Use separately named `nav` elements and space them as groups | D11.2 |
| Example text language in the component library was not marked | axe | Set `lang="en"` and `lang="ru"` on those parts | D7.7 |

Previously recorded automated keyboard and structure checks (26 November; not
rerun for this report) covered the skip link, focus ring, keyboard-only journey,
mobile menu Escape behaviour, page language, one `h1`, landmarks, Russian
long-text overflow and the service-list `role="status"`. These checks do not
replace the human review below.

## 3. Manual check

The manual check is for **Nana Fish, accessibility lead**; the agent has not
performed or filled it in. Follow the steps and enter results in
[ACCESSIBILITY-MANUAL-CHECK.md](./ACCESSIBILITY-MANUAL-CHECK.md). The sheet
covers the same page states in Estonian and Russian. Keep its result, notes,
checker and date cells blank until the human check is completed.
