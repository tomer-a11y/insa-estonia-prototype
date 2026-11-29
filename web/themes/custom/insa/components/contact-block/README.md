# Contact block (`contact-block`)

Counselling contacts: phone, email, booking link, opening hours and languages.

- **Group in the Canvas library:** Contact
- **Used in:** Home (general counselling line); the service and counselling point templates through the `insa_counselling_contact` block (D9.3).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `heading` | text | yes | For example the name of the counselling point. |
| `phone` | text | no | Written as people dial it, for example "+372 600 0000". |
| `email` | email address | no | The email address for questions. |
| `booking_url` | link address | no | Where to book a meeting. |
| `hours` | text, several lines | no | Plain text; line breaks are kept. |
| `languages` | list of strings | no | The languages counselling is offered in. |

## Accessibility

Each channel has a visible text label as well as an icon. The phone number is a `tel:` link and the email a `mailto:` link. Opening hours keep their line breaks. The channel list is left out when there is no phone, email or booking link, so screen readers never announce an empty list.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Book a meeting", "Email", "Languages", "Opening hours", "Phone". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:contact-block', {"heading": "Counselling line"}, with_context = false) }}
```

The styles (`contact-block.css`) load automatically with the component, as does the script where there is one.
