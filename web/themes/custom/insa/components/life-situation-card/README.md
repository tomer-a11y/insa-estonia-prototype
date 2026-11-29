# Life situation card (`life-situation-card`)

An entry point into a life situation, for example "I am learning Estonian". Leads to the services for that situation.

- **Group in the Canvas library:** Services
- **Used in:** Home (five life situations), footer variant without description.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `title` | text | yes | The life situation in the reader's words. |
| `description` | text | no | What the reader finds behind the card, in one sentence. |
| `icon` | string, one of `suitcase`, `book`, `house`, `globe`, `people` | yes | A picture that supports the title. |
| `url` | link address | yes | The service list filtered by this life situation. |

## Accessibility

The title is a real link, and the whole card is clickable through a stretched link, so there's one tab stop per card. The icon is decorative (`aria-hidden`).

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:life-situation-card', {"title": "I am learning Estonian", "icon": "book", "url": "/et/teenused?life_situation=learning"}, with_context = false) }}
```

The styles (`life-situation-card.css`) load automatically with the component, as does the script where there is one.
