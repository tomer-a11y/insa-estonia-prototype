# Site header (`site-header`)

The top of every page: site name, main menu, language switcher and contact link. On small screens the menu opens from a button.

It follows TEDI's header in three rows, each with its own container, so the bars span the full width:

1. **Top bar:** the language switcher and the contact link, always visible.
2. **Main row:** the site name and, below 1200 px, the "Menu" button.
3. **Main navigation:** TEDI's blue top navigation from 1200 px; below that, a panel that opens from the button.

- **Group in the Canvas library:** Navigation. Hidden in the library: only the Canvas page variants use it (D10.7).
- **Used in:** the `header` slot of `page-frame` in both Canvas page variants (D10.1), with the main menu block in `navigation`, the language switcher block in `language` and the site name (branding block) in `branding`.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `contact_url` | link address | no | Where the always-visible contact link leads. |
| `contact_label` | text | no | For example "Contact". |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `branding` | The site name or logo, linking to the home page. |
| `navigation` | The main menu block. |
| `language` | The language switcher block. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

Below 1200 px the main menu collapses behind a button with a visible "Menu" label with `aria-expanded` and `aria-controls`. Opening moves focus into the menu, and Escape closes it and returns focus to the button. The language switcher and the contact link stay visible at every width. Without JavaScript the menu is simply shown. The header isn't sticky, so it never covers focused content (WCAG 2.4.11). The `nav` landmark comes from the menu block placed in the slot, so the component adds none of its own.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Menu". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:site-header', {}, with_context = false) }}
```

The styles (`site-header.css`) load automatically with the component, as does the script where there is one.
