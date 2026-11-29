/**
 * @file
 * Site header: collapses the main menu below 1200 px behind a disclosure
 * button. Opening moves focus into the menu; Escape closes it and returns
 * focus to the button (docs/SPEC.md, section 2). Without JavaScript the menu
 * stays visible.
 */
((Drupal, once) => {
  const wide = window.matchMedia('(min-width: 75rem)');

  function setOpen(toggle, menu, open, moveFocus) {
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    menu.hidden = !open;
    if (open && moveFocus) {
      const first = menu.querySelector('a, button, input, select, textarea, [tabindex]:not([tabindex="-1"])');
      if (first) {
        first.focus();
      }
    }
  }

  function update(toggle, menu) {
    if (wide.matches) {
      toggle.hidden = true;
      setOpen(toggle, menu, true, false);
    }
    else {
      toggle.hidden = false;
      setOpen(toggle, menu, false, false);
    }
  }

  Drupal.behaviors.insaSiteHeader = {
    attach(context) {
      once('insa-site-header', '[data-site-header]', context).forEach((header) => {
        const toggle = header.querySelector('[data-site-header-toggle]');
        const menu = header.querySelector('[data-site-header-menu]');
        if (!toggle || !menu) {
          return;
        }
        update(toggle, menu);
        wide.addEventListener('change', () => update(toggle, menu));
        toggle.addEventListener('click', () => {
          const open = toggle.getAttribute('aria-expanded') !== 'true';
          setOpen(toggle, menu, open, true);
        });
        header.addEventListener('keydown', (event) => {
          if (event.key === 'Escape' && !wide.matches && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(toggle, menu, false, false);
            toggle.focus();
          }
        });
      });
    },
  };
})(Drupal, once);
