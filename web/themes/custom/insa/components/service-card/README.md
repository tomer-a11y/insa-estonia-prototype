# Service card (`service-card`)

A short preview of a service: name, summary, cost and tags, linking to the service page.

- **Group in the Canvas library:** Services
- **Used in:** Home (featured services), service list (each result), service template (related services).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `title` | text | yes | The name of the service. |
| `summary` | text | no | Two sentences about the service. |
| `url` | link address | yes | The service page. |
| `cost` | text | no | For example "Free". |
| `tags` | list of strings | no | Short facts such as level, format and city. |

## Accessibility

The linked title is the only tab stop. Cost and tags are text, not colour.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Cost". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:service-card', {"title": "Estonian course A2, evening, Tartu", "url": "/et/teenused/eesti-keele-kursus-a2"}, with_context = false) }}
```

The styles (`service-card.css`) load automatically with the component, as does the script where there is one.
