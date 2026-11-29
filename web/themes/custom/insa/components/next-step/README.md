# Next step (`next-step`)

The main action of a service page, for example registering for a course. Answers "What to do now?".

- **Group in the Canvas library:** Services
- **Used in:** Service template: the answer to "What to do now?"; event template: the registration link. Both through the `insa_next_step` block (D10.3).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `label` | text | yes | What the reader does, for example "Register for the course". |
| `url` | link address | yes | Where the action takes place. |
| `type` | string, one of `register`, `apply`, `contact`, `read` | yes | Sets the icon of the button. |
| `is_external` | yes/no | no | The link leads to another website. |

## Accessibility

One clear primary action. The type sets the icon. An external link gets an icon and visually hidden text ("opens an external site"), so the warning doesn't rely on the picture.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "What to do now?", "opens an external site". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:next-step', {"label": "Register for the course", "url": "https://example.com/register", "type": "register"}, with_context = false) }}
```

The styles (`next-step.css`) load automatically with the component, as does the script where there is one.
