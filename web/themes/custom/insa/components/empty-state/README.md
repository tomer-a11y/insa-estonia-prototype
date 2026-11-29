# Empty state (`empty-state`)

Shown when a list has no results: explains why and offers a way forward.

- **Group in the Canvas library:** Content
- **Used in:** Service list, when no service matches the filters.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | Say plainly that nothing was found. |
| `text` | text, several lines | no | Suggest what to do next. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `actions` | A way forward, for example a link to counselling. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

Gives a way forward (the actions slot, for example the counselling contact) instead of a dead end.

It follows TEDI's empty state: a centred white card, the heading in brand colour at `h3` size (the element stays `h2`, so the heading order holds), and links in the actions slot styled as TEDI's secondary buttons.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:empty-state', {"heading": "No services match your choices"}, with_context = false) }}
```

The styles (`empty-state.css`) load automatically with the component, as does the script where there is one.
