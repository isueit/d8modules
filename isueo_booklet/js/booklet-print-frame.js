/**
 * @file
 * The front page's Print button: loads the print view in a hidden frame and
 * opens the browser's print dialog, without leaving the page.
 *
 * Without the script, the button is a link to the print view.
 */
((Drupal, once) => {
  // Resolves when every image has loaded or failed, or after the timeout.
  function imagesReady(doc, timeout) {
    const pending = [...doc.images].map((img) => {
      // Lazy images in a hidden frame never come into view.
      img.loading = 'eager';
      return img.complete ? null : new Promise((resolve) => {
        img.addEventListener('load', resolve, { once: true });
        img.addEventListener('error', resolve, { once: true });
      });
    }).filter(Boolean);
    return Promise.race([
      Promise.all(pending),
      new Promise((resolve) => { setTimeout(resolve, timeout); }),
    ]);
  }

  function printBooklet(link) {
    if (link.getAttribute('aria-disabled') === 'true') {
      return;
    }
    link.setAttribute('aria-disabled', 'true');
    const status = link.querySelector('.isueo-booklet-print-status');
    status.textContent = Drupal.t('Preparing the booklet for printing…');

    // Kept at a page's width off screen; display: none would stop it loading.
    const frame = document.createElement('iframe');
    frame.className = 'isueo-booklet-print-frame';
    frame.setAttribute('aria-hidden', 'true');
    frame.tabIndex = -1;
    frame.title = Drupal.t('Booklet for printing');
    const done = () => {
      link.removeAttribute('aria-disabled');
      status.textContent = '';
      frame.remove();
    };
    frame.addEventListener('load', async () => {
      const win = frame.contentWindow;
      await imagesReady(win.document, 30000);
      await win.document.fonts.ready;
      // Some browsers return from print() before the dialog closes.
      win.addEventListener('afterprint', () => setTimeout(done, 100), { once: true });
      win.focus();
      win.print();
    }, { once: true });
    frame.src = link.href;
    document.body.appendChild(frame);
  }

  Drupal.behaviors.isueoBookletPrintFrame = {
    attach(context) {
      once('isueo-booklet-print-frame', '[data-isueo-booklet-print-frame]', context).forEach((link) => {
        link.setAttribute('role', 'button');
        link.addEventListener('click', (event) => {
          event.preventDefault();
          printBooklet(link);
        });
      });
    },
  };
})(Drupal, once);
