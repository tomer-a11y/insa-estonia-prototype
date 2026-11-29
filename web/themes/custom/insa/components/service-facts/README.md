# Service facts (`service-facts`)

The fixed questions of every service page: who it is for, what you get and what it costs, plus optional details.

- **Group in the Canvas library:** Services
- **Used in:** Service template: the first three of the four fixed questions, in this order, and `field_details` as `details` (D10.5). The fourth, "What to do now?", is `next-step`.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `audience` | formatted text (HTML) | yes | Who can use the service, and any conditions. |
| `benefit` | formatted text (HTML) | yes | What the person gets from the service. |
| `cost` | text | yes | For example "Free". |
| `details` | formatted text (HTML) | no | Optional extra information. |

## Accessibility

Each question is a level-2 heading, so screen reader users can jump between them. The question texts are translated interface strings, the same on every service.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Cost", "More details", "What do you get?", "Who is it for?". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:service-facts', {"audience": "<p>Adults who live in Tartu and have finished level A1.</p>", "benefit": "<p>Sixty hours of teaching in a small group, and a certificate.</p>", "cost": "Free"}, with_context = false) }}
```

The styles (`service-facts.css`) load automatically with the component, as does the script where there is one.
