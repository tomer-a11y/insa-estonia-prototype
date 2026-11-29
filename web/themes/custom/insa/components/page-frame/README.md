# Page frame (`page-frame`)

The landmarks of every page: header, main content and footer.

- **Group in the Canvas library:** Layout. Disabled in the library: only the Canvas page variants use it (D10.1).
- **Used in:** Canvas page variants `insa_default` and `insa_entity`.
- **Component library page:** listed without a rendering (`thirdPartySettings.insa_core.library_preview: false`). Every page of the site shows it, and a second `main` inside the library page would break the one-main-landmark rule.

## Slots

| Slot | What goes in |
| --- | --- |
| `header` | The site header (`site-header` with its blocks). It isn't wrapped in the page container: the header sets its own containers, so its bars span the full width. |
| `content` | Status messages, the page title (where the variant has one), the translation notice and the page content marker. |
| `footer` | The site footer (`site-footer`). |

Pass slot content as a variable with the slot's name or in a render array's `#slots`; the template prints each slot with `{{ name }}`.

## Accessibility

Renders the page's `header`, `main` and `footer` landmarks, which `site-header` and `site-footer` deliberately don't (D7.3). `main` has `id="main-content"` and `tabindex="-1"`, so the skip link in `html.html.twig` moves focus there. The footer landmark appears only when the footer has content.

## Text and translation

The component contains no text.
