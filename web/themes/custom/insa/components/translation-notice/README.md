# Translation notice (`translation-notice`)

Tells the reader that the page is not available in their language and links to the Estonian version.

- **Group in the Canvas library:** Content (hidden from the Canvas library: rendered by code, `noUi`)
- **Used in:** the top of `main` in the Canvas page variant `insa_entity` (D10.1), rendered by the `insa_translation_notice` block plugin (step 9) when a page has no translation in the current language. The block renders it, so it's hidden from the Canvas library (`noUi`).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `message` | text | yes | For example "This page is not available in English." |
| `link_label` | text | no | For example "Read it in Estonian". |
| `link_url` | link address | no | The Estonian version of the page. |

## Accessibility

A note at the top of the content that says the page isn't available in the reader's language and links to the Estonian version. The information icon is decorative.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).

## Use in Twig

```twig
{{ include('insa:translation-notice', {"message": "This page is not available in English."}, with_context = false) }}
```

The styles (`translation-notice.css`) load automatically with the component, as does the script where there is one.
