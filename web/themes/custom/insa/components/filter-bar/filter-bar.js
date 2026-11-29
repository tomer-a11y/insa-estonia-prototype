/**
 * @file
 * Filter bar: announces the new result count after an AJAX update.
 *
 * Views AJAX replaces the whole list, including the live region of the count,
 * and screen readers don't reliably read a live region that arrives with its
 * text already in it. Drupal.announce() uses one live region that stays on the
 * page. On a full page load nothing is announced: the page itself is read.
 */
((Drupal, once) => {
  Drupal.behaviors.insaFilterBar = {
    attach(context) {
      if (context === document) {
        return;
      }
      once('insa-filter-bar-announce', '.filter-bar__count', context).forEach((count) => {
        const text = count.textContent.trim();
        if (text) {
          Drupal.announce(text, 'polite');
        }
      });
    },
  };
})(Drupal, once);
