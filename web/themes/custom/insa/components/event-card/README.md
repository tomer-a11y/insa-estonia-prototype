# Event card (`event-card`)

A short preview of an upcoming event: name, date, place and languages.

- **Group in the Canvas library:** Services
- **Used in:** Home (upcoming events); on an event's own page without title and link, through the Event details block (D10.3).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `title` | text | no | The name of the event. |
| `date_text` | text | yes | Written out, for example "12 March 2027, 17:00–19:00". |
| `venue` | text | no | Where the event takes place. |
| `url` | link address | no | The event page. |
| `language_badges` | list of strings | no | The languages of the event. |

## Accessibility

The date is text, not only an icon. The languages have a visually hidden label, so the abbreviations don't stand alone.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Languages". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:event-card', {"title": "Information day for newcomers", "date_text": "12 March 2027, 17:00–19:00", "url": "/et/sundmused/infopaev"}, with_context = false) }}
```

The styles (`event-card.css`) load automatically with the component, as does the script where there is one.
