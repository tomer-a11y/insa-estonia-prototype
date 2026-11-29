# Card grid (`card-grid`)

Arranges cards in a responsive grid: one column on phones, two on tablets, and two or three on large screens.

- **Group in the Canvas library:** Layout
- **Used in:** Home (life situation cards), About (teaser cards).

Result lists of views (service list, featured and related services, events, news) reuse the grid on their `<ul>`: their HTML list style has the class `card-grid card-grid--N`, and `insa_preprocess_views_view_list()` attaches this component's styles. The list keeps its semantics.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `columns` | integer, one of `2`, `3` | no | How many cards sit side by side on large screens. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `items` | The cards to arrange. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

One column on mobile, two from 768 px, and two or three from 1200 px. The reading order stays the source order.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:card-grid', {}, with_context = false) }}
```

The styles (`card-grid.css`) load automatically with the component, as does the script where there is one.
