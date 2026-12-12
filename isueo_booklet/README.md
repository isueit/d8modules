# ISUEO Booklet

Publishes multi-page booklets (RHRA action plans, First Impressions reports, 4-H fair books) as accessible web pages, with a print view made from them.

## Content model

Two content types:

- **Booklet** (`isueo_booklet`) holds the settings for the whole booklet, on the website and in print: title, subtitle, website banner, print cover, partner logos and table of contents.
  The form groups settings into **Website** (an edge-to-edge banner for the booklet's web page), **Print** (the printed cover and table of contents) and **Booklet outline** (page order for the website's sidebar navigation and the printed booklet). Title and subtitle are used by both.
  Print cover styles: Image (with an Image Fit: show the whole image, fill the cover, or a half-page image), Photo Mosaic, Designed image (a finished cover as one image; its alt text must include every word on it), Text only and No cover. The form shows only the fields the chosen style uses.
- **Booklet Page** (`isueo_booklet_page`) holds the content. Each page has a **Booklet** (`field_booklet_root`), a **Parent page** (`field_booklet_parent`, the booklet or another page, so pages can nest) and a **Weight** (`field_booklet_weight`).
  These aren't on the page form: the Add page and Add subpage links set them, and the Booklet outline changes them.

Page content is built from paragraphs in **Add Content** (`field_add_booklet_content`), using the shared types from [ISUEO Paragraphs](../isueo/isueo_paragraphs). Card Row and Feature with Large Image Block are added to that field automatically on sites that have them. Cards are only allowed inside a Card Row, so they always come in an approved layout.

## Requirements

- [ISUEO Paragraphs](../isueo/isueo_paragraphs)
- Paragraphs, Entity Reference Revisions, Field Group, Scheduler
- Core: Node, Path, Menu UI, Options, Media, Media Library
- The site's **Image** media type (`media.type.image`), used by the cover image fields

Optional: Simple XML Sitemap. When it's enabled, booklet pages are included in the sitemap (and not submitted to IndexNow), unless the site already has its own setting for them.

## Uninstalling

Deletes all booklets and booklet pages and their paragraphs, then both content types and their fields.
