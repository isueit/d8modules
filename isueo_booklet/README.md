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
Both use `templates/page--isueo-booklet.html.twig`, which follows the Landing Page's full-width setup: content up to 1200px wide, no theme sidebars. Both print their own title in place of the page title block.
For now, Print opens the browser's print dialog; it will move to the booklet's print view once that exists.

## Requirements

- [ISUEO Paragraphs](../isueo/isueo_paragraphs)
- Paragraphs, Entity Reference Revisions, Field Group, Scheduler
- Core: Node, Path, Menu UI, Options, Media, Media Library
- The site's **Image** media type (`media.type.image`), used by the cover image fields

Optional: Simple XML Sitemap. When it's enabled, booklet pages are included in the sitemap (and not submitted to IndexNow), unless the site already has its own setting for them.

## Uninstalling

Deletes all booklets and booklet pages and their paragraphs, then both content types and their fields.
