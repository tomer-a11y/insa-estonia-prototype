# Page title (`page-title`)

The main heading of the page, with an optional short introduction under it. Use it once per page.

- **Group in the Canvas library:** Content
- **Used in:** All templates: service, counselling point and event pages, and the service list.

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `title` | text | yes | The main heading of the page. |
| `lead` | text, several lines | no | One or two sentences that tell the reader what the page offers. |

## Accessibility

Renders the page's only `h1`. Don't combine it with `hero` on the same page.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:page-title', {"title": "Estonian language courses"}, with_context = false) }}
```

The styles (`page-title.css`) load automatically with the component, as does the script where there is one.
