# ISUEO Booklet

Publishes multi-page booklets (RHRA action plans, First Impressions reports, 4-H fair books) as accessible web pages, with a print view made from them.

## Content model

One content type, **Booklet** (`isueo_booklet`), for every page. A page with no **Booklet** (`field_booklet_root`) is a cover page and starts a booklet; other pages belong to a booklet and have a **Parent page** (`field_booklet_parent`) and **Weight** (`field_booklet_weight`).

Page content is built from paragraphs in **Add Content** (`field_add_booklet_content`), using the shared types from [ISUEO Paragraphs](../isueo/isueo_paragraphs). The Card Deck, Content Card, Image Card and Feature with Large Image Block types are added to that field automatically on sites that have them.

## Requirements

- [ISUEO Paragraphs](../isueo/isueo_paragraphs)
- Paragraphs, Entity Reference Revisions, Field Group, Scheduler
- Core: Node, Path, Menu UI, Options, Media, Media Library
- The site's **Image** media type (`media.type.image`), used by the cover image fields

Optional: Simple XML Sitemap. When it's enabled, booklet pages are included in the sitemap (and not submitted to IndexNow), unless the site already has its own setting for them.

## Uninstalling

Deletes all booklet pages and their paragraphs, then the content type and its fields.
