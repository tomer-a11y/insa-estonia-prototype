# Hero (`hero`)

The opening of a page: a heading that says what the page is for, a short text, and optional actions and image.

- **Group in the Canvas library:** Content
- **Used in:** Home (purpose statement above the fold), About.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | Say in one sentence what the reader can do here. |
| `text` | text, several lines | no | A short explanation under the heading. |
| `image` | image (Canvas image object) | no | Optional image next to the text. Describe it in the alternative text, or leave that empty if it is decorative. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `actions` | Optional buttons or links under the text. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

Renders the page's only `h1`, so the purpose of the page is the first heading. The image is optional and needs alternative text; a decorative image gets an empty one.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:hero', {"heading": "Information and services for people who live in Estonia or are moving back"}, with_context = false) }}
```

The styles (`hero.css`) load automatically with the component, as does the script where there is one.
