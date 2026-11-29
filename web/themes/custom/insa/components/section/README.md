# Section (`section`)

A titled part of a page, with an optional "see all" link. Put cards, lists or text inside.

- **Group in the Canvas library:** Layout
- **Used in:** Home: around every block (life situations, featured services, events, news); service template (related services).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | The title of this part of the page. |
| `heading_level` | integer, one of `2`, `3` | no | Use 2 for a main section of the page and 3 for a section inside another section. |
| `link_label` | text | no | Optional "see all" link. Make the text meaningful on its own, for example "All services". |
| `link_url` | link address | no | Where the "see all" link leads. |

## Slots

Slots have no `examples` in the metadata: Canvas would render an example on the live page whenever the slot is empty (D10.8). The demo content of the component library page is in `thirdPartySettings.insa_core.demo_slots`.

| Slot | What goes in |
| --- | --- |
| `content` | Cards, lists or text of this section. |

Pass slot content as a variable with the slot's name, for example `{{ include('insa:filter-bar', {filters: exposed}) }}`, or in a render array's `#slots`. The template prints each slot with `{{ name }}`, so `{% embed %}` block overrides don't reach it.

A section whose content renders empty, such as a Views block without results, isn't rendered at all, so its heading never stands alone.

## Accessibility

`heading_level` keeps the heading order right: 2 for a top-level section, 3 inside another section. The "see all" link text must make sense on its own.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:section', {"heading": "Featured services"}, with_context = false) }}
```

The styles (`section.css`) load automatically with the component, as does the script where there is one.
