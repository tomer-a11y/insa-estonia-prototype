# Accordion (`accordion`)

A section the reader can open and close, for details that not everyone needs.

- **Group in the Canvas library:** Content
- **Used in:** FAQ-style content on Canvas pages. Not in the service template: Canvas can't map `field_details` to the `content` slot, so `service-facts` shows the details (D10.5).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | What the reader finds inside. |
| `open` | yes/no | no | Show the content when the page loads. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `content` | The text shown when the section is open. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

## Accessibility

A native `details` and `summary` element: keyboard-operable and announced as expandable by screen readers, with no JavaScript needed.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:accordion', {"heading": "More details"}, with_context = false) }}
```

The styles (`accordion.css`) load automatically with the component, as does the script where there is one.
