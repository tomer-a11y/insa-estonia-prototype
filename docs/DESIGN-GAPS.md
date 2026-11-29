# Design gaps: theme `insa` compared with TEDI

Annex 7, section 4 asks the site to follow the TEDI design system's principles. Since step 6, the theme has used TEDI's **tokens** (colours, type scale, spacing, radii). This analysis compares our **components and page patterns** with TEDI's. It was written before the changes; the "Planned change" column is what the design pass implements (docs/DECISIONS.md, D16.1).

## Sources and versions (checked 29 November 2026)

| Source | Version | Where |
| --- | --- | --- |
| TEDI Core: tokens and SCSS | `@tedi-design-system/core` **6.14.0** (npm, 24 Nov 2026) | [core-6.14.0](https://github.com/TEDI-Design-System/core/tree/core-6.14.0/src/variables) |
| TEDI React: component source and SCSS modules | `@tedi-design-system/react` **21.0.0** (npm, 26 Nov 2026; built on core 6.13.0) | [react-21.0.0](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components) |
| Storybook | Storybook 10.5.10, React "main" | [storybook.tedi.ee/react/main](https://storybook.tedi.ee/react/main/) |
| Documentation (Zeroheight) | Current | [tedi.ee](https://www.tedi.ee/1ee8444b7/p/33df89-sissejuhatus) |

**Method.** Values were read from TEDI's SCSS and component source at the release tags. The Zeroheight pages render with JavaScript and couldn't be read by machine, so where TEDI's written guidance (not its code) would settle a point, this document says so.

**Notation.** "R:" means `react-21.0.0/src/tedi/components/`. Values are TEDI token names, resolved.

## Global rules

| Topic | TEDI | Current `insa` | Gap | Planned change |
| --- | --- | --- | --- | --- |
| Page background | `html, body`: `--tedi-neutral-300` #F0F0F2 ([core `_base.scss`](https://github.com/TEDI-Design-System/core/blob/core-6.14.0/src/_base.scss)). White cards and header sit on it | White page | Different | Page background #F0F0F2. Header, cards, filter panel and empty state become white surfaces on it |
| Focus ring | 2 px solid outline (`--tedi-borders-02`) in #005AA3, offset 1 px | 3 px, offset 2 px | Thicker than TEDI | 2 px, offset 1 px. That still meets spec section 6 (at least 2 px, 7.02:1 against white) |
| Links | Underlined at rest. Hover #004277 and active #003662, with no change in thickness. No `:visited` style | Underlined. Hover also thickens the underline to 2 px | Small | Hover changes colour only, as TEDI does |
| Icons | Material Symbols outlined; 16, 18 and 24 px (`--icon-02/03/05`) | Material Symbols, 24 px everywhere | Sizes | Use 16 px for breadcrumb separators and 18 px in buttons and notices, as TEDI does. 24 px elsewhere |
| Typography | Roboto. h1 2rem/300 … h4 1.25rem; mobile values below 48rem; body 1rem/1.5rem. No "lead" style | Same scale (step 6). Lead and hero text use the h4 size | None | No change. Lead text keeps the h4 size, since TEDI has no lead token |

## Page patterns

| Pattern | TEDI | Current `insa` | Gap | Planned change |
| --- | --- | --- | --- | --- |
| Header ([R:layout/header](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/layout/header), [docs](https://www.tedi.ee/1ee8444b7/p/68343d-header)) | White, shadow `0 1px 5px` at 20% alpha. Main row at least 84 px (56 px below 62rem). An optional top bar (2.5rem, bottom border #E1E2E5) holds secondary items. Navigation links are dark (#151926), not underlined, underlined on hover | White, 1 px bottom border. The site name and tools are in one row, then a row of blue underlined links | Layout, link style, shadow | Top bar: language switcher and contact. Main row: site name and navigation. Dark navigation links underlined on hover; the current page bold. Shadow instead of border. **Changed during implementation:** the six Russian labels didn't fit beside the site name at 1200 px, so the navigation became a third row: TEDI's blue top navigation bar (white links at 0.875rem; hover #004277; the current page bold on #003662). Below 1200 px the panel has the dark links planned here (D16.1) |
| Mobile menu ([R:layout/mobile-nav](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/layout/mobile-nav)) | Primary icon-only button, 3.5rem square; a drawer below the header | Primary button with icon and the visible word "Menüü"; links listed below | Label, list style | Keep the visible label, because a word is clearer than an icon for readers new to the site. Style the panel as TEDI's: full-width rows, 2.75rem high, separated by #E1E2E5 |
| Container | Max-width tokens up to xxl 1440 px; xl 1320 px | 1320 px (xl) | None | No change |
| Page gutter | `--layout-page-spacing-x` 40 / 24 / 8 px | 40 / 24 / 16 px | Mobile 16 px instead of 8 px | Keep 16 px on phones: 8 px puts text almost at the screen edge. Recorded as a deviation |
| Grid | 12 columns, gutter 1.5rem | Card grid 1/2/3 columns, gap 1.5rem | None | No change |
| Breakpoints | md 48rem, lg 62rem, xl 75rem | md 48rem, lg 75rem (spec section 6) | lg differs | Keep the spec's breakpoints. Our lg equals TEDI's xl |
| Section spacing | No token; `VerticalSpacing` uses 1em between children | 2.5rem between page sections | TEDI is silent | Keep 2.5rem (`tedi-dimensions-16`) |
| Hero / page title | No TEDI component | Hero: brand-light panel, 8 px radius | Not covered | A TEDI Card with background `brand-quaternary` (#E7F0F6) and the card radius (4 px) |
| Footer ([R:layout/footer](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/layout/footer), [docs](https://www.tedi.ee/1ee8444b7/p/24148f-footer)) | Background `--general-surface-inverted-secondary` #34394C. Padding 2.5rem (1rem below 48rem). Sections with bold white headings; white underlined links with a 0.5rem gap | Brand blue #004277. Menu headings hidden | Colour, headings | Background #34394C. The two menus show their headings ("Elusündmused", "Õiguslik teave"), so the footer reads as labelled sections. Link gap 0.5rem |

## Components

| `insa` component | Closest TEDI component | Current `insa` | Gap | Planned change |
| --- | --- | --- | --- | --- |
| Buttons (base styles, `next-step__button`, filter submit, menu toggle) | Button ([R:buttons/button-content](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/buttons/button-content), [docs](https://www.tedi.ee/1ee8444b7/p/10984a-button)): pill radius `--tedi-radius-09`; 400 weight; 2.5rem high (2.75rem below 48rem); padding 0.5 × 1.125rem; primary #005AA3, hover #004277, active #003662; disabled #F0F0F2 / #E1E2E5 / #9293A4. Secondary: white, border #9293A4, text #005AA3 | 4 px radius, bold, 2.5rem everywhere | Radius, weight, mobile height, secondary variant missing | Pill radius, 400 weight, 2.75rem below 48rem. Add the secondary style for the empty state's actions |
| Links in text, `section__link`, `teaser__link` | Link ([R:navigation/link](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/navigation/link), [docs](https://www.tedi.ee/1ee8444b7/p/76e0c0-link)): `iconRight` 18 px with a 0.25rem gap | 24 px arrow icon | Icon size | 18 px icon |
| External link marker (`next-step`) | Not automatic; stories use `north_east`; docs unverified | `open_in_new` icon plus hidden text | TEDI not settled | Keep `open_in_new` (same icon family) and the hidden text |
| `service-card`, `contact-block`, `teaser` | Card ([R:content/card](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/content/card), [docs](https://www.tedi.ee/1ee8444b7/p/35d515-card)): 1 px #E1E2E5, radius 4 px, no shadow, padding 1rem (1.5rem large) | Border #9293A4, radius 8 px, padding 1.5rem; teaser grey without border | Border colour, radius, padding, teaser surface | White cards, 1 px #E1E2E5, 4 px radius, padding 1rem (1.5rem from 48rem) |
| `life-situation-card` (whole card is a link) | CardButton ([R:buttons/card-button](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/buttons/card-button), [docs](https://www.tedi.ee/1ee8444b7/p/4191c7-card-button)): hover border #99BDDA, bg #E7F0F6; active border #4587BC, bg #D0E1EE | Hover border #005AA3, bg #E7F0F6; no active state; 8 px radius | Hover border, active state, radius | TEDI's hover and active colours, 4 px radius. Icon box radius 4 px |
| `event-card` | Card with `border="top-primary"`: 4 px top accent; other sides 1 px #E1E2E5; white | Grey #F9F9F9, top accent only | Surface, borders | White card, 1 px #E1E2E5, 4 px brand top border, 4 px radius |
| `next-step` | Card with `border="left-primary"` and background brand-quaternary | Left accent and light blue background, no other borders | Other borders | 1 px #E1E2E5 on the other sides, 4 px radius. The button is a TEDI primary button |
| Tags (`service-card__tag`, `event-card__badge`) | Tag ([R:tags/tag](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/tags/tag), [docs](https://www.tedi.ee/1ee8444b7/p/6524c4-tag)), secondary: #F0F0F2 bg, at least 1.5rem high, padding-x 0.25rem, 0.875rem text, radius 4 px | Service tags close to it; event badges bordered | Event badges differ; sizes | Both are TEDI secondary tags |
| `accordion` | Accordion ([R:content/accordion](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/content/accordion), [docs](https://www.tedi.ee/1ee8444b7/p/00e937-accordion)): header 1 px #E1E2E5, radius 4 px, white, padding 1rem; title secondary text at body weight; `expand_more` in brand colour, rotates; hover #E7F0F6, active #D0E1EE | Border #9293A4; title blue and bold; chevron in link colour; no active state | Colours, weight, active state | TEDI's colours, weight and states. Native `details`/`summary` stays, since it works without JavaScript. No "Ava/Sulge" label, which TEDI makes optional |
| `filter-bar` and its form | Field, Select, Label ([R:form](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/form)): control 2.5rem (2.75rem below 48rem), border #838494, radius 4 px; hover and focus border #005AA3, focus adds an inset 1 px (2 px total); label 400 weight in #4B4E62 | Grey panel; border #9293A4; bold labels; outline focus | Control border, label style, focus, panel | White card panel. Control border #838494, TEDI hover and focus, labels at 400 weight in #4B4E62. The native select arrow stays (TEDI's custom select is a JavaScript widget). The `fieldset`/`legend` stay, as spec section 6 requires them |
| Language switcher | HeaderLanguage ([R:layout/header/components/header-language](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/layout/header/components/header-language)): dropdown with a code ("EST") | All three native names as links | Pattern differs | Keep all three names visible (spec section 5: readers who don't read the current language find theirs without opening anything). Styled as TEDI header actions in the top bar |
| `breadcrumb` | Breadcrumbs ([R:navigation/breadcrumbs](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/navigation/breadcrumbs), [docs](https://www.tedi.ee/1ee8444b7/p/43adad-breadcrumbs)): `chevron_right` 16 px in brand colour; underlined links at 1rem; current item #4B4E62; below 48rem the "short" variant shows only the parent as a back link with `arrow_back` | Small text (0.875rem), 24 px grey separators, full trail on phones | Size, separator, mobile variant | 1rem text, 16 px brand separators. Below 48rem only the parent link with a back arrow, without JavaScript |
| `translation-notice`, Drupal messages | Alert ([R:notifications/alert](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/notifications/alert), [docs](https://www.tedi.ee/1ee8444b7/p/63ede6-alert)), info: 1 px #337BB5 border on all sides, bg #D0E1EE, radius 4 px, padding 1rem × 1.25rem (1rem below 48rem), 18 px icon with a 0.5rem gap. No left bar | 4 px left accent bar, no radius, 24 px icon | Border style, radius, icon size | TEDI's alert box. Messages use TEDI's success, warning and danger colours |
| `empty-state` | EmptyState ([R:content/empty-state](https://github.com/TEDI-Design-System/react/tree/react-21.0.0/src/tedi/components/content/empty-state), [docs](https://www.tedi.ee/1ee8444b7/p/6792c3-empty-state)): centred, white, 1 px #E1E2E5, radius 4 px, padding 1.5rem (1rem below 48rem); heading in the h3 style and brand colour; centred secondary text; actions as buttons | Grey panel, left-aligned, heading in the h2 size, actions as links | Surface, alignment, heading, actions | TEDI's box and alignment. The heading stays an `h2` element (the page's outline) with the h3 look. Actions become buttons. TEDI's default icon is left out as decoration |
| `site-header`, `site-footer` | See "Page patterns" | | | |
| `hero` | None (see "Page patterns") | | | |
| `page-title`, `section`, `card-grid`, `service-facts`, `text`, `page-frame` | No TEDI component: built from Heading, VerticalSpacing and Grid | Use TEDI's type scale and spacing | None | No change beyond the shared tokens |

## What TEDI doesn't settle

| Topic | What we do | Why |
| --- | --- | --- |
| Hero and page title | Heading with lead text; the hero is a light-blue card | TEDI-ready has no hero component |
| The external-link icon | `open_in_new` plus hidden text "avab välise veebilehe" | TEDI adds no icon itself, and its docs couldn't be read; the hidden text is what screen readers need |
| Section spacing | 2.5rem between sections | No TEDI token |
| Lead text | The h4 size in secondary colour | No TEDI token |

## Tokens added (all TEDI Core 6.14.0)

| Token in `insa` | TEDI source | Value |
| --- | --- | --- |
| `--insa-color-page` | `--tedi-neutral-300` (page background) | #F0F0F2 |
| `--insa-color-input-border` | `--form-input-border-default` | #838494 |
| `--insa-color-text-disabled` | `--general-text-disabled` | #9293A4 |
| `--insa-color-card-hover-border` | `--button-card-hover-border` | #99BDDA |
| `--insa-color-card-active-border` | CardButton active border | #4587BC |
| `--insa-color-info-border` | `--general-status-info-border` | #337BB5 |
| `--insa-color-success-border`, `-warning-border`, `-danger-border` | alert borders | #599E75, #BA830D, #DF6565 |
| `--insa-color-footer` | `--general-surface-inverted-secondary` | #34394C |
| `--insa-shadow-header` | header shadow, `0 1px 5px 0 --tedi-alpha-20` | 20% black. The alpha's base colour is assumed black |
| `--insa-radius-pill` | `--tedi-radius-09` | 22.5rem |
| `--insa-icon-size-small`, `--insa-icon-size-xs` | `--icon-03`, `--icon-02` | 1.125rem, 1rem |
| `--insa-control-height` below 48rem | `--form-field-height`, `--button-md-height` | 2.75rem |
| `--insa-card-padding` | `--card-padding-md-default`; `--card-padding-lg` | 1rem; 1.5rem from 48rem |
| `--insa-header-height` | `--layout-header-height` | 84 px; 56 px below 75rem |

## After the design pass (D16.3)

At the user's request, three values were changed after the pass:

- the page background is now `tedi-neutral-200` (#F9F9F9)
- cards and notices have 12 px corners, and fields are pill-shaped, as on terviseportaal.ee
- the home hero shows a photo

`docs/DESIGN.md` lists them under "Deviations from TEDI".
