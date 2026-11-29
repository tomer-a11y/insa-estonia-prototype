# Design

This document explains the visual design of the sample website: where each value comes from and why it was chosen. Annex 7, section 4 asks for this justification of colours, typography, visual hierarchy and components.

- The first section, **Justification**, is the short version for the solution description.
- The sections after it are the reference: every value, its TEDI token and its contrast.
- [`DESIGN-GAPS.md`](DESIGN-GAPS.md) compares each component and page pattern with TEDI.

## Justification

The site follows **TEDI**, the design system for Estonian state services. It uses TEDI's tokens, and also its components and page patterns where TEDI has them (TEDI Core 6.14.0, TEDI React 21.0.0). The aim is consistency: a reader who knows other state websites recognises how this one works. Each deviation from TEDI has a reason that comes from the readers; they are listed at the end of this section.

### Colours

**Choice.** A light grey page with white content surfaces. One brand blue for links, buttons, the main navigation and the focus ring. A dark footer. Status colours only in notices.

**TEDI source.** The page background `tedi-neutral-200` (#F9F9F9), the surface `general-surface-primary`, the brand blue `general-surface-brand-primary` (#005AA3), the footer `general-surface-inverted-secondary` (#34394C), and TEDI's status tokens.

**Why.** White cards on a grey page show what belongs together. One action colour teaches readers what they can click. All text meets WCAG 2.2 AA: body text 16.64:1, links at least 6.67:1, the footer 11.44:1. Links are underlined, so colour is never the only cue.

### Typography

**Choice.** Roboto. Body text 16 px with a 24 px line height, in lines of at most 75 characters. TEDI's heading scale, smaller on phones. Buttons and labels in regular weight; bold only for short labels, such as the site name, the current page and "Cost:".

**TEDI source.** `family-default`, `body-regular-*`, and `heading-h1` to `heading-h4` with their mobile values.

**Why.** Roboto has Estonian and Cyrillic letters, so the three languages look the same. Short lines and generous spacing help readers who are learning Estonian. Because little text is bold, bold keeps its meaning.

### Visual hierarchy

**Choice.** One main heading per page. On a service page, the four fixed questions are headings, always in the same order. One filled button per service page, for registration; outlined buttons for other actions. When no service matches, a centred box offers a way forward.

**TEDI source.** The heading styles, Button (primary and secondary), Card with a left accent for the next step, and EmptyState.

**Why.** Readers scan for their question. The same order on every service page means they find the cost or the registration in the same place each time. One filled button answers "What do I do now?", and an empty list never ends the journey.

### Components

**Choice.** Each component looks and behaves like its TEDI counterpart: Card (service, contact, teaser, and the event card with its top accent), CardButton (life situations), Tag, Accordion, Alert (translation notice, system messages), Breadcrumbs with the short version on phones, form fields with TEDI's border and focus ring, the Header with a top bar and the blue top navigation, and the Footer with section headings.

**TEDI source.** The React components at release 21.0.0, rebuilt as Drupal Single Directory Components in Twig and CSS. `DESIGN-GAPS.md` links each one.

**Why.** Editors build pages in Drupal Canvas, where TEDI's React code can't run. Rebuilding TEDI's look and states keeps the site consistent with other state services. The components use native HTML (links, `details`, `select`), so everything works without JavaScript and with assistive technology.

### Icons

**Choice.** Material Symbols, outlined, in TEDI's three sizes: 24 px for life situations and contact details, 18 px in buttons, links and notices, 16 px between breadcrumb items. An icon never appears without text.

**TEDI source.** TEDI's icon family and its sizes `icon-05`, `icon-03` and `icon-02`.

**Why.** Icons help readers with little Estonian recognise a topic. The text carries the meaning, so screen readers and translations don't depend on icons. The icons come in an inline SVG sprite, which needs no extra download.

### Spacing and layout

**Choice.** Content up to 1320 px wide, with side margins of 16, 24 and 40 px. Spacing only from TEDI's scale. 12 px corners on cards and notices; rounded ("pill") buttons and fields; round icon backgrounds. Controls 44 px tall on phones and 40 px from 768 px. Cards in one, two or three columns.

**TEDI source.** `layout-container-max-width-xl`, `layout-page-spacing-x`, `tedi-dimensions-*`, `tedi-radius-09` (also TEDI's `icon-background-radius`), `form-field-height`, `button-md-height`, `card-padding-*`.

**Why.** Taller controls are easier to tap. On phones, one column keeps the reading order the same as on a computer. A fixed scale makes pages predictable, including the pages editors build in Canvas.

### Deviations from TEDI

| Where | TEDI | This site | Why |
| --- | --- | --- | --- |
| Menu button on phones | Icon only | Icon and the word "Menüü" | A word is clearer than an icon for readers new to the site |
| Language switcher | Dropdown with language codes | All three language names, always visible | Readers who don't read the current language find theirs without opening anything (spec section 5) |
| Side margin on phones | 8 px | 16 px | With 8 px, text almost touches the screen edge |
| Breakpoints | 576, 768, 992, 1200, 1400 px | 768 and 1200 px | Spec section 6; a subset of TEDI's |
| Select field | TEDI's own select, a JavaScript widget | The browser's select, with TEDI's border and focus | Works without JavaScript and with all assistive technology |
| Empty state | A default illustration | No illustration | It would be decoration |
| Hero | No TEDI component | A light-blue TEDI card with heading, text and a photo of a person | TEDI doesn't cover it; a real person makes the opening friendlier |
| Page background | `tedi-neutral-300` (#F0F0F2) | `tedi-neutral-200` (#F9F9F9) | A lighter, calmer reading surface; all contrast ratios rise |
| Corners | 4 px on cards and fields | 12 px on cards and notices; pill-shaped fields; round icon backgrounds | As on terviseportaal.ee, a state website built with TEDI, so the look is familiar |
| External links | No automatic icon | The `open_in_new` icon and hidden text | Readers know before they leave the site |

## Basis: the TEDI design system

The design follows **TEDI** (*Terve Eesti Disainisüsteem*), the design system that grew out of TEHIK for Estonian state services. TEDI is published openly:

| What | Where | Licence |
| --- | --- | --- |
| Design tokens (`tokens.json`, generated from TEDI's Figma), SCSS and CSS | [`@tedi-design-system/core`](https://www.npmjs.com/package/@tedi-design-system/core), repository [TEDI-Design-System/core](https://github.com/TEDI-Design-System/core) | MIT |
| React, Angular and Vue component libraries | [TEDI-Design-System on GitHub](https://github.com/TEDI-Design-System) | MIT |
| Roboto 2.137 font files, bundled in the core package | Google, [googlefonts/roboto-2](https://github.com/googlefonts/roboto-2) | Apache License 2.0 |
| Material Symbols icons, TEDI's icon family | Google, [google/material-design-icons](https://github.com/google/material-design-icons) | Apache License 2.0 |

**Versions used:**
- TEDI Core **6.14.0**, published 24 November 2026, for the tokens. Checked on 26 November 2026.
- TEDI React **21.0.0**, published 26 November 2026, for the components and their states. Checked on 29 November 2026.

**Tokens, components and patterns.** The site is built from Drupal Single Directory Components (Twig and CSS), so TEDI's React and Angular components can't be used directly.
- The theme takes TEDI's **tokens**: colours, type scale, spacing, radii, focus colours, layout widths.
- Each component rebuilds the look and the states (hover, active, focus, disabled) of its TEDI counterpart, read from TEDI's component source.
- `DESIGN-GAPS.md` lists each pair and what was changed (D16.1).
- A team that later adopts TEDI components directly would get the same look.

**Licences.**
- TEDI's MIT notice is kept in `web/themes/custom/insa/css/TEDI-LICENSE.txt`, and `css/tokens.css` refers to it.
- The Apache 2.0 texts are in `fonts/LICENSE-Apache-2.0.txt` and `icons/LICENSE-Apache-2.0.txt`.
- Apache 2.0 is compatible with GPL-2.0-or-later through GPL version 3. The fonts and icons are separate asset files, not code linked into Drupal.
- `docs/LICENCES.md` (build step 15) lists them all.

## Colours

All colours come from TEDI Core 6.14.0's default theme. `css/tokens.css` names the TEDI token for each value. The contrast ratios were calculated with the WCAG 2.2 relative-luminance formula.

| Use in the theme | TEDI token | Value | Contrast | WCAG 2.2 AA |
| --- | --- | --- | --- | --- |
| Page background | `tedi-neutral-200` | `rgb(249 249 249)` | | |
| Body text on white | `general-text-primary` | `rgb(21 25 38)` | 17.52:1 | Pass (4.5:1) |
| Body text on the page background | `general-text-primary` on `tedi-neutral-200` | | 16.64:1 | Pass |
| Secondary text on white | `general-text-secondary` | `rgb(75 78 98)` | 8.19:1 | Pass |
| Secondary text on light grey surface | `general-text-secondary` on `general-surface-tertiary` | | 7.19:1 | Pass |
| Links on white | `link-primary-default` | `rgb(0 90 163)` | 7.02:1 | Pass |
| Links on the page background | `link-primary-default` on `tedi-neutral-200` | | 6.67:1 | Pass |
| Link hover on white | `link-primary-hover` | `rgb(0 66 119)` | 10.27:1 | Pass |
| Links on light brand surface | `link-primary-default` on `general-surface-brand-quaternary` | | 6.08:1 | Pass |
| White text on brand buttons | `general-text-white` on `general-surface-brand-primary` | | 7.02:1 | Pass |
| White text on the dark footer | `general-text-white` on `general-surface-inverted-secondary` | `rgb(52 57 76)` | 11.44:1 | Pass |
| Text on the info notice | `general-text-primary` on `general-status-info-background-light` | `rgb(208 225 238)` | 13.08:1; links 5.24:1 | Pass |
| Form field borders | `form-input-border-default` | `rgb(131 132 148)` | 3.69:1 | Pass (3:1 for UI parts) |
| Secondary button borders | `general-border-secondary` | `rgb(146 147 164)` | 3.03:1 | Pass (3:1 for UI parts) |
| Error and success text | `general-status-danger-text`, `general-status-success-text` | | 6.45:1, 6.43:1 | Pass |

**Not used for text.**
- `general-text-disabled` (3.03:1) is only allowed on disabled controls, which WCAG 1.4.3 exempts.
- `general-border-primary` (light grey) is used only for card edges and dividers, never as the only edge of a control. White cards are 1.05:1 against the page and their border 1.23:1: their edges are decorative, and the underlined link text shows what can be clicked.

**Links are underlined**, so they are recognisable without colour (WCAG 1.4.1).

## Focus

Every focusable element gets TEDI's focus ring: a **2 px outline in brand blue with a 1 px gap** (`tedi-borders-02`, `general-effect-colors-focus-outset-outer-shadow`). It is 7.02:1 against white and 6.67:1 against the page. The spec asks for at least 2 px and 3:1.

- **Dark surfaces:** the footer and the blue navigation bar use TEDI's inverted, white ring instead (11.44:1 on the footer, 7.02:1 on the bar). On the bar the ring is drawn inside the link.
- **Form fields:** TEDI's field ring: the border turns brand blue and an inset line of the same colour doubles it to 2 px.
- **Life situation cards:** the ring goes around the whole card, which is the visible target.
- **Checked by a test:** `tests/playwright/tests/focus.a11y.spec.ts` tabs through the home page, the service list (with and without results), a service and a counselling point at 375, 834 and 1440 px. For every focused element it checks that the element is on screen, and that the ring is at least 2 px with at least 3:1 contrast against the colours next to it.

## Typography

- **Family:** Roboto (`family-default`), self-hosted from the files TEDI Core ships. The Latin and Latin Extended subsets cover Estonian (õ, ä, ö, ü, š, ž), and the Cyrillic subsets cover Russian. The weights are 300, 400 (with italic) and 700, in 16 WOFF2 files totalling 252 KB. Only the subsets a page needs are downloaded (`unicode-range`).
- **Body:** 16 px with a 24 px line height (`body-regular-size`, `body-regular-line-height`). The spec asks for 16–18 px and a line height of at least 1.5.
- **Line length:** text blocks are limited to 75 characters (`max-inline-size: 75ch`), per spec section 6.
- **Headings:** TEDI's scale, mobile first.

| Level | Mobile (TEDI mobile tokens) | From 768 px (TEDI default tokens) | Weight |
| --- | --- | --- | --- |
| H1 | 24 / 32 px | 32 / 46 px | 300 (`heading-h1-weight`) |
| H2 | 22 / 28 px | 28 / 36 px | 400 |
| H3 | 20 / 26 px | 24 / 32 px | 400 |
| H4 | 18 / 24 px | 20 / 26 px | 400 |

- **Weights:** buttons, field labels and accordion titles are regular (400), as in TEDI. Bold is kept for short labels.
- **Long text:** strings and long words wrap instead of overflowing (`overflow-wrap`). This is checked with long Russian strings and a 40-character word from step 7 on (spec section 6).

## Visual hierarchy and layout

- **Page frame:** header, main content and footer, matching the landmarks the spec requires. The content width is capped at 1320 px (`layout-container-max-width-xl`). The page is light grey (`tedi-neutral-200`, one step lighter than TEDI's default page); the header, cards, filter panel and notices are white surfaces on it.
- **Header:** white with TEDI's light shadow (`0 1px 5px`, 20% alpha). Its main row is 84 px tall from 1200 px and 56 px below (`layout-header-height`).
- **Side gutters:** 16 px on mobile, 24 px on tablets, and 40 px from 1200 px (`layout-page-spacing-x`).
- **Top spacing:** 24 px above the content (`layout-page-spacing-top`).
- **Spacing and radii:** spacing comes from TEDI's dimension scale (`tedi-dimensions-*`, from 2 px to 64 px). Cards, the hero, the filter panel, the empty state, the accordion and notices have 12 px corners (`tedi-dimensions-07`), as on terviseportaal.ee. Buttons, single-line fields and selects are pill-shaped, and icon backgrounds are round (`tedi-radius-09`). Tags, images, the skip link and editing tabs keep TEDI's 4 px, so tags don't look like buttons.
- **Cards:** padded 16 px on phones and 24 px from 768 px (`card-padding-md-default`, `card-padding-lg`).
- **Controls:**
  - 44 px tall on phones and 40 px from 768 px (`form-field-height`, `button-md-height`)
  - buttons padded 18 × 8 px (`button-md-*`)
  - every interactive target at least 24 × 24 px (WCAG 2.5.8)
- **Breakpoints:** 768 px and 1200 px, as spec section 6 specifies. TEDI's grid uses 576, 768, 992, 1200 and 1400 px, so the site's breakpoints are a subset of TEDI's.

## Icons

- **Set:** a subset of Material Symbols (Outlined), TEDI's icon family.
- **Sizes:** TEDI's: 24 px (`icon-05`) for life situations and contact details, 18 px (`icon-03`) in buttons, links, notices and the header, 16 px (`icon-02`) for breadcrumb separators.
- **Delivery:** an **inline SVG sprite** (`templates/misc/icon-sprite.html.twig`), as spec section 6 requires, rather than TEDI's icon font. An inline sprite needs no extra request, scales with text, and lets icons stay `aria-hidden` while visible or visually hidden text carries the meaning.
- **Symbols included:**
  - the five life situation icons: suitcase, book, house, globe, people (`field_icon` values, D4.3)
  - external link, menu, close, chevron, expand, phone, email, time and arrow, for the components in step 7

## Values not taken from TEDI

| Value | Why |
| --- | --- |
| Link underline offset 0.15 em | Readability of underlined links; TEDI has no token for it |
| Line length 75 characters | Spec section 6 |
| Breakpoints 768 and 1200 px | Spec section 6; a subset of TEDI's |
| Side margin 16 px on phones (TEDI: 8 px) | With 8 px the text almost touches the screen edge |
| 40 px between page sections | TEDI has no section spacing token; the value is `tedi-dimensions-16` |
| Lead text in the H4 size and secondary colour | TEDI has no lead token |
| The header shadow's colour | TEDI gives it as `tedi-alpha-20`; black is assumed as its base |
| Page background `tedi-neutral-200` instead of `tedi-neutral-300` | A lighter page, user decision (D16.3) |
| 12 px corners; pill-shaped fields | As on terviseportaal.ee, user decision (D16.3); 12 px is `tedi-dimensions-07` |

## Sample images

- **Home page hero: a photo** of a smiling woman with people talking behind her: "Business Woman" by Direct Media, from StockSnap, released under **CC0 1.0** (DECISIONS.md, D16.3). It replaced the drawn "Kogukond" illustration.
- **Five illustrations:** simple flat drawings in the theme's own colours (brand blue, its tints, and an amber and a green accent), drawn for this project (D13.2). The about page's hero uses one.
- They carry no text, so they don't need translating, and their alt text is in all three languages.

## Not yet designed

- **Logo and favicon.** No INSA brand assets were available, so the header shows the site name as text, and the site has no favicon. Browsers then request `/favicon.ico` and get a 404, which is cosmetic.

## Components

The 20 components (`web/themes/custom/insa/components/`) are built from the same tokens. The 20th, `page-frame`, holds the page's landmarks for the Canvas page variants (DECISIONS.md, D10.1). Each one's README explains its use, props and accessibility. The design choices shared by all of them:

- **Cards** (life situation, service, contact, event, teaser) are TEDI cards: white, a 1 px light border, 12 px corners, no shadow. The event card has TEDI's 4 px top accent, and the next step has a left accent on a light blue surface.
  - Their title is a real link, and the only tab stop.
  - The life situation card is TEDI's CardButton: clickable as a whole through a stretched link, with TEDI's hover and pressed colours and the focus ring around the whole card.
- **One primary action per service page.** `next-step` is the only filled brand-blue button on a service page, so "What to do now?" stands out. Other actions, such as those of the empty state, are TEDI's secondary (outlined) buttons. External links get an icon and visually hidden text.
- **Information isn't conveyed by colour alone.** Cost, tags, dates and languages are text, with text labels next to their icons. Icons are decorative (`aria-hidden`).
- **Fixed questions as headings.** On a service page the questions in `service-facts` are level-2 headings in a fixed order, the same on every service, so readers and screen reader users find the answers in the same place.
- **Responsive without breakpoint-specific markup.** Cards sit in `card-grid`: one column on phones, two from 768 px, and two or three from 1200 px.
- **Header in three rows**, as in TEDI: a top bar with the language switcher and the contact link, the main row with the site name, and the main navigation. From 1200 px the navigation is TEDI's blue top navigation bar. Below 1200 px it collapses behind a "Menüü" button, while the top bar stays visible.
- **Breadcrumbs:** below 768 px only the parent page shows, as a back link (TEDI's short breadcrumb), without JavaScript.
- **Long text.** Every component is checked with Russian text at least 47% longer than its example and a 40-character word, at 320, 375, 834 and 1440 px (D7.5, D16.1). Text wraps, nothing reaches outside its component, and nothing is cut off.

