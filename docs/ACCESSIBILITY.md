# Accessibility check

Annex 7, section 6 asks for the results of the accessibility check. This document gives:

1. the automated results per page and language (axe, Lighthouse)
2. the main issues found while building and how each was fixed
3. the manual check table, which a person fills in; the agent prepared it and the test pages

**Target:** WCAG 2.2 level AA (docs/SPEC.md, section 6).

## 1. Automated results

### axe (`@axe-core/playwright` 4.14.0)

- **Rules:** WCAG 2.0, 2.1 and 2.2 at levels A and AA (tags `wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa`, `wcag22aa`).
- **When:** run by the browser test suite on every CI run and locally (`ddev exec -d /var/www/html/tests/playwright npx playwright test`), on a site freshly installed by `ddev insa-install`.
- **Result on 26 November 2026:** **0 violations on every page tested.**

| Page | Estonian | English | Russian | Test file |
| --- | --- | --- | --- | --- |
| Home | 0 | 0 | 0 | `canvas-pages.spec.ts`, `journey.spec.ts` (375 px) |
| Service list, filtered | 0 | 0 | 0 | `service-list.spec.ts`, `journey.spec.ts` |
| Service list, no results | 0 | 0 | 0 | `service-list.spec.ts` |
| Service detail | 0 | 0 | 0 | `content-templates.spec.ts`, `journey.spec.ts` |
| Service detail with the details accordion | 0 | | | `content-templates.spec.ts` |
| Service shown in the source language, with translation notice | | 0 | | `content-templates.spec.ts` |
| Counselling point | 0 | 0 | 0 | `journey.spec.ts`, `content-templates.spec.ts` |
| Event | 0 | | | `content-templates.spec.ts` |
| About | 0 | 0 | 0 | `canvas-pages.spec.ts` |
| Accessibility statement, privacy notice | 0 | 0 | 0 | `canvas-pages.spec.ts` |
| Page not found, password reset | 0 | 0 | 0 | `empty-pages.a11y.spec.ts` |
| Component library (every component, at 320, 375, 834 and 1440 px) | | 0 | | `component-library.a11y.spec.ts` |

### Other automated checks

- **Keyboard:**
  - The skip link is the first focusable element on the home page in all three languages, and moves focus to `main`.
  - The focus ring is at least 2 px.
  - On the home page, the service list with and without results, a service and a counselling point, at 375, 834 and 1440 px: every focusable element, including the mobile menu's links, shows a ring of at least 2 px with at least 3:1 against the adjacent colours, and is on screen when focused (`focus.a11y.spec.ts`, D16.2).
  - The documented journey runs by keyboard only, and each focused element is on screen (WCAG 2.4.11).
  - The menu below 1200 px opens from a button and Escape returns focus.
- **Language:** `lang` on `html` per page and on every language switcher link.
- **Structure:** one `h1` per page; `header`, `main` and `footer` landmarks; the four fixed questions of a service in order.
- **Long text:** every component with Russian text at least 47% longer than its example and a 40-character word, at 320, 375, 834 and 1440 px: no horizontal scrolling, nothing outside its component, nothing clipped (D16.2).
- **Live region:** the service list's result count has `role="status"` and is also announced after AJAX filtering.

### Lighthouse

**Not recorded yet.** The agent session that built step 14 wasn't allowed to download and run the Lighthouse package (DECISIONS.md, D14.8). A person runs it inside DDEV and fills in this table:

`CHROME_PATH=/opt/ms-playwright/chromium-1254/chrome-linux64/chrome npx lighthouse@12.2.1 http://localhost/et --only-categories=accessibility --chrome-flags="--headless=new --no-sandbox"`

| Page | et | en | ru |
| --- | --- | --- | --- |
| Home (`/et`, `/en`, `/ru`) | | | |
| Service list (`/et/teenused`, `/en/services`, `/ru/uslugi`) | | | |
| Service detail (the A2 Tartu course) | | | |
| Counselling point (Tartu) | | | |

## 2. Issues found and fixed

| Issue | Found by | Fix | DECISIONS.md |
| --- | --- | --- | --- |
| Long words and long Russian strings overflowed at 375 px | Component library test | `overflow-wrap: anywhere` on text | D7.5 |
| The skip link test failed where a form autofocused a field | Keyboard test | Tests use pages without autofocus; from step 11 the home page | D6.10 |
| English example text could appear on Estonian pages when a component slot was empty | Review of Canvas rendering | Slot examples removed; demo content moved out of Canvas's reach | D10.8 |
| An empty list (`<ul>`) was announced when a counselling point had no phone, email or booking link | Review of the rendered service page | The list renders only when it has items | D10.3 |
| A section heading could stand alone when its list was empty | Review | `section` renders only with content | D10.2 |
| Headings were stripped from rich text in Canvas | Rendered legal pages | Each heading is a `section` with its own `h2` | D11.2 |
| "Email" stayed English on Russian pages | Screenshots of the journey | The label has its own translation context | D14.7 |
| The two footer menus read as one list | Screenshot review | Separate `nav` elements with their own names, spaced as groups | D11.2 |
| The language of the example texts in the component library wasn't marked | axe | `lang="en"` and `lang="ru"` on those parts | D7.7 |

## 3. Manual check (to be done by a person)

**To be completed by a person**, with a keyboard and a screen reader (for example NVDA with Firefox, or VoiceOver with Safari), at 375 px and at desktop width. The agent has not done this check.

For each page, mark Pass or Fail and add notes. The pages to check are the same as above: home, service list (filtered and empty), service detail, counselling point, about, in Estonian and Russian at least.

| Check | Home | Service list | Service detail | Counselling point | About | Notes |
| --- | --- | --- | --- | --- | --- | --- |
| Keyboard navigation: every function by keyboard, logical order, no traps | | | | | | |
| Visible focus on every interactive element, never hidden | | | | | | |
| Heading structure: one `h1`, no skipped levels, headings describe the content | | | | | | |
| Form fields: labels, grouping, errors, result count announced | | | | | | |
| Alternative texts: images described, decorative images silent | | | | | | |
| Language: screen reader switches language for the language links | | | | | | |
| Zoom to 200% and 400% (reflow), no loss of content | | | | | | |

**Checked by:** _name, date, browser and screen reader versions_.
