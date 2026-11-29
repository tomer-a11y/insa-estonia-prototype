# Site footer (`site-footer`)

The bottom of every page: links to the life situations, contacts and the organisation's name and address.

- **Group in the Canvas library:** Navigation
- **Used in:** the `footer` slot of `page-frame` in both Canvas page variants (D10.1): the footer menu block (the five life situations) and the legal menu block (D11.2) in `links`, spaced as two groups, a `text` component with the contact in `contact`. Hidden in the Canvas library (D10.7).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `org_name` | text | no | The name of the organisation. |
| `address` | text, several lines | no | Postal address; line breaks are kept. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `links` | Links to the life situations and the legal pages, one menu block each. |
| `contact` | Phone, email and other contact details. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

TEDI's footer: a dark surface, carried by the component itself so it reads the same in isolation, with white text (11.44:1) and TEDI's inverted, white focus ring. Each menu block shows its title as a visible `h2` section heading (`label_display: visible` in both page variants), which also names its `nav` landmark. The `footer` landmark comes from the page template, so the component adds none of its own.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:site-footer', {}, with_context = false) }}
```

The styles (`site-footer.css`) load automatically with the component, as does the script where there is one.
