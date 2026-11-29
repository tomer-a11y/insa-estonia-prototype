# Filter bar (`filter-bar`)

Holds the filters of a list and announces the number of results.

- **Group in the Canvas library:** Services (hidden from the Canvas library: rendered by code, `noUi`)
- **Used in:** Service list: wraps the Views exposed filters (step 8). Rendered by the theme, so it's hidden from the Canvas library (`noUi`).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `result_count_label` | text | no | For example "12 services found". Announced to screen readers when it changes. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `filters` | The filter form. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

The result count is a polite live region (`role="status"`), so screen readers announce new counts after filtering (spec section 6). The element is always present, so updates are announced.

With JavaScript, `filter-bar.js` announces the new count through `Drupal.announce()` after Views replaces the list by AJAX. A live region that arrives with its text already in it isn't read reliably. While the AJAX request runs, the Apply button is disabled and shown de-emphasised, and it stays usable without JavaScript.

The fieldset and legend around the filters come from the theme's `views-exposed-form--insa-services--page-1.html.twig`.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:filter-bar', {}, with_context = false) }}
```

The styles (`filter-bar.css`) load automatically with the component, as does the script where there is one.
