# Text (`text`)

Formatted text written by an editor: paragraphs, lists, links and emphasis.

- **Group in the Canvas library:** Content
- **Used in:** About; the legal pages, one per section (D11.2); the contact in the site footer (D10.6).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `text` | formatted text (HTML) | yes | Paragraphs, lists and links. For a heading, put the text in a section. |

## Accessibility

In Canvas the text uses Canvas's own format `canvas_html_block`, which allows paragraphs, lists, links, bold, italic and underline, and filters everything else (D2.11). Canvas locks that format, so it has no headings: a longer text is split into `section` components, whose heading prop gives the `h2` or `h3` (D11.2).

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:text', {"text": "<p>Integratsiooni Sihtasutus supports people who settle in Estonia, learn Estonian or return home.</p>"}, with_context = false) }}
```

The styles (`text.css`) load automatically with the component, as does the script where there is one.
