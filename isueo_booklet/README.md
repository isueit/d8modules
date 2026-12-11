# ISUEO Booklet

Publishes multi-page booklets (RHRA action plans, First Impressions reports, 4-H fair books) as accessible web pages, with a print view made from them.

## Content model

Two content types:

- **Booklet Cover** (`isueo_booklet`) starts a booklet: title, subtitle, cover style and images, partner logos, and table of contents settings.
  Cover styles: Image (with an Image Fit: show the whole image, fill the cover, or a banner across the top), Photo Mosaic, Designed image (a finished cover as one image; its alt text must include every word on it), Text only and No cover. The form shows only the fields the chosen style uses.
- **Booklet Page** (`isueo_booklet_page`) holds the content. Each page has a **Booklet** (`field_booklet_root`, the cover), a **Parent page** (`field_booklet_parent`, the cover or another page, so pages can nest) and a **Weight** (`field_booklet_weight`).

Page content is built from paragraphs in **Add Content** (`field_add_booklet_content`), using the shared types from [ISUEO Paragraphs](../isueo/isueo_paragraphs). The Card Deck, Content Card, Image Card and Feature with Large Image Block types are added to that field automatically on sites that have them.

## Requirements

- [ISUEO Paragraphs](../isueo/isueo_paragraphs)
- Paragraphs, Entity Reference Revisions, Field Group, Scheduler
- Core: Node, Path, Menu UI, Options, Media, Media Library
- The site's **Image** media type (`media.type.image`), used by the cover image fields

Optional: Simple XML Sitemap. When it's enabled, booklet pages are included in the sitemap (and not submitted to IndexNow), unless the site already has its own setting for them.

## Uninstalling

Deletes all booklet covers and pages and their paragraphs, then both content types and their fields.
