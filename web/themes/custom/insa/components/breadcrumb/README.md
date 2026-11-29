# Breadcrumb (`breadcrumb`)

Shows where the page sits in the site, from the home page to the current page.

- **Group in the Canvas library:** Navigation (hidden from the Canvas library: rendered by code, `noUi`)
- **Used in:** Service template (Home › life situation › service), rendered through core's breadcrumb block. The items are objects, a shape Canvas can't store (D2.4), so the component is hidden from the Canvas library (`noUi`).

## Props

| Prop | Type | Required | What it's for |
| --- | --- | --- | --- |
| `items` | list of objects | yes | From the home page to the current page. Every item has a label; all except the last have a URL. |

## Accessibility

A `nav` landmark labelled "Breadcrumb", with an ordered list. The last item is the current page (`aria-current="page"`, not a link). The separators are decorative icons.

Below 48rem it follows TEDI's short breadcrumb: only the parent page shows, as a back link with an arrow. The other items stay in the markup and CSS hides them (`display: none`, so screen readers on phones get the same short trail), so the switch needs no JavaScript. The site name still links to the home page.

## Text and translation

All visible text comes from props or slots, or from translatable interface strings, so the component contains no hard-coded visible text. Text props are plain prose without a maximum length, so Canvas can translate them (D2.4).
Interface strings: "Breadcrumb". Their Estonian and Russian translations are in `web/themes/custom/insa/translations/`.

## Use in Twig

```twig
{{ include('insa:breadcrumb', {"items": [{"label": "Home", "url": "/et"}, {"label": "I am learning Estonian", "url": "/et/teenused?life_situation=learning"}, {"label": "Estonian course A2, evening, Tartu"}]}, with_context = false) }}
```

The styles (`breadcrumb.css`) load automatically with the component, as does the script where there is one.
