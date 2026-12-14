/**
 * @file
 * Booklet subnav: collapses into a toggle on phones and tablets.
 */
((Drupal, once) => {
  Drupal.behaviors.isueoBookletSubnav = {
    attach(context) {
      once('isueo-booklet-subnav', '.isueo-booklet-subnav .subnav__toggle', context).forEach((toggle) => {
        // Without the script the list just stays open.
        toggle.hidden = false;
        toggle.addEventListener('click', () => {
          toggle.setAttribute('aria-expanded', toggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true');
        });
      });
    },
  };
})(Drupal, once);
