/**
 * @file
 * The print view's Print button opens the browser's print dialog.
 */
((Drupal, once) => {
  Drupal.behaviors.isueoBookletPrint = {
    attach(context) {
      once('isueo-booklet-print', '[data-isueo-booklet-print]', context).forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => window.print());
      });
    },
  };
})(Drupal, once);
