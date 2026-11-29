# Teaser (`teaser`)

A short text with a link to read more, for example about the organisation.

- **Group in the Canvas library:** Content
- **Used in:** Home (about teaser), About (teaser cards).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | The topic in a few words. |
| `heading_level` | integer, one of `2`, `3` | no | Use 2 when the teaser stands alone and 3 inside a section. |
| `text` | text, several lines | no | One or two sentences. |
| `url` | link address | no | Where "read more" leads. |
| `link_label` | text | no | Meaningful on its own, for example "Read about our work". |

## Accessibility

`heading_level` fits the teaser into the page's heading order: 2 when it stands alone, 3 inside a section. The link text must make sense on its own.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:teaser', {"heading": "About us"}, with_context = false) }}
```

The styles (`teaser.css`) load automatically with the component, as does the script where there is one.
