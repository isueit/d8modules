# ISUEO Booklet

Publishes multi-page booklets (RHRA action plans, First Impressions reports, 4-H fair books) as accessible web pages, with a print view made from them.

## Content model

Two content types:

- **Booklet** (`isueo_booklet`) holds the settings for the whole booklet, on the website and in print: title, subtitle, intro, website banner, print cover, partner logos and table of contents.
  The form groups settings into **Website** (an edge-to-edge banner for the booklet's web page), **Print** (the printed cover and table of contents) and **Booklet outline** (page order for the website's sidebar navigation and the printed booklet). Title and subtitle are used by both. The intro sits under them on the booklet's front page, above the table of contents.
  Print cover styles: Image (with an Image Fit: show the whole image, fill the cover, or a half-page image), Photo Mosaic, Designed image (a finished cover as one image; its alt text must include every word on it), Text only and No cover. The form shows only the fields the chosen style uses.
- **Booklet Page** (`isueo_booklet_page`) holds the content. Each page has a **Booklet** (`field_booklet_root`), a **Parent page** (`field_booklet_parent`, the booklet or another page, so pages can nest) and a **Weight** (`field_booklet_weight`).
  These aren't on the page form: the Add page and Add subpage links set them, and the Booklet outline changes them.

Page content is built from paragraphs in **Add Content** (`field_add_booklet_content`), using the shared types from [ISUEO Paragraphs](../isueo/isueo_paragraphs). Card Row and Feature with Large Image Block are added to that field automatically on sites that have them. Cards are only allowed inside a Card Row, so they always come in an approved layout.

## Display

The booklet's front page (`templates/node--isueo-booklet--full.html.twig`) shows the website banner edge to edge, then the title, subtitle, date (the booklet's Authored on month and year), intro, a Table of Contents list, and Start reading and Print buttons, with partner logos last. The banner goes in the theme's full-width `post_nav` region when the theme has one.
The Table of Contents list shows top-level pages only, each as a numbered row that links to the page. The Table of contents depth (top-level pages, or pages and subpages) is for the page navigation and print. When Show table of contents is unchecked, print has no contents and the page navigation lists top-level pages only (`isueo_booklet_nav_depth()`).
Booklet pages (`templates/node--isueo-booklet-page--full.html.twig`) show a subnav beside the page title (with the booklet title as an eyebrow above it) and content, with Previous and Next links in reading order. The subnav follows the iastate22 Subnav component: the booklet title (linking to the front page), the top-level pages, and the current page's subpages, down to the navigation depth. On phones and tablets it collapses into a "Table of Contents" toggle.
A "Skip to page content" link at the top of the subnav lets keyboard users jump past it.
With Pathauto, booklets get `/booklet-title` and pages `/booklet-title/page-title` (patterns in `config/optional`); renaming a booklet updates its pages' aliases, except ones set by hand.
Both use `templates/page--isueo-booklet.html.twig`, which follows the Landing Page's full-width setup: content up to 1200px wide, no theme sidebars. Both print their own title in place of the page title block.
The front page's Print button opens the print view, `/node/{booklet}/print` (`BookletPrintController`, `templates/isueo-booklet-print.html.twig`): the cover, the printed table of contents (when Show table of contents is on, at the booklet's depth), then every page in reading order, with each top-level page starting a new sheet. It shows the same pages the viewer sees on the website, so editors see unpublished ones. On screen it has a note, a Print button and a link back; those don't print. It uses a bare page template (`page--isueo-booklet-print.html.twig`), without the site header or menus.

The print design (`css/booklet-print.css`): a full-bleed cover in the chosen style (photo, mosaic or designed image, or a red title sheet), then an inside sheet with the intro and contents, then the pages. Each top-level page starts a sheet; subpage titles are smaller, and headings inside the content are smaller still, in Merriweather. Every sheet after the cover has a header with the booklet title and subtitle, and a footer with the theme's header logo and the page number. The site footer follows the last page; the theme's print styles reduce it to the contact info and equal opportunity statement. Gold appears only as text on red or as rules beside red text, never as text on white. The theme's print stylesheet forces sizes, link styles and page padding, so the booklet's own print rules use `!important` where they must override it.

## Requirements

- [ISUEO Paragraphs](../isueo/isueo_paragraphs)
- Paragraphs, Entity Reference Revisions, Field Group, Scheduler
- Core: Node, Path, Menu UI, Options, Media, Media Library
- The site's **Image** media type (`media.type.image`), used by the cover image fields

Optional: Simple XML Sitemap. When it's enabled, booklet pages are included in the sitemap (and not submitted to IndexNow), unless the site already has its own setting for them.

## Uninstalling

Deletes all booklets and booklet pages and their paragraphs, then both content types and their fields.
