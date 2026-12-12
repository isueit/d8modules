# ISUEO Paragraphs

Shared paragraph types for ISUEO content types, so modules such as Newsletter and Booklet can use the same components without depending on each other.

| Paragraph type | Machine name | Fields |
| --- | --- | --- |
| Create Content | `create_content` | `field_create_content_title`, `field_create_content_body` |
| Section Heading | `section_heading` | `field_section_heading` |
| Staff Information | `staff_information` | `field_staff_selector` |
| Embed Content | `embed_content` | `field_embed_block` (code_embed format) |
| Existing Content | `existing_content` | `field_existing_content_search` (news articles) |
| Article | `featured_content` | `field_featured_content_title`, `field_featured_content_body` |
| Image | `featured_image` | `field_newsletter_featured_image` (banner from `images/`) |
| Save the Date | `save_the_date` | `field_newsletter_event_date`, `_title`, `_time`, `_location`, `_link` |

### Block paragraph types (config/optional)

These embed a custom block. Each is added only on sites that have its block type's module and Inline Entity Form, and is removed if that block type is deleted.

| Paragraph type | Machine name | Field | Custom block type (module) |
| --- | --- | --- | --- |
| Card Deck | `card_blocks` | `field_card_block` | `isueo_card_deck` (isueo_card_deck) |
| Content Card | `content_card` | `field_content_card` | `content_card` (content_bean_cards) |
| Image Card | `image_card` | `field_image_card` | `image_card` (image_bean_cards) |
| Feature with Large Image Block | `feature_with_large_image_block` | `field_feature_large_image_block` | `feature_with_large_image` (feature_with_large_image) |

When a site installs one of those modules later, Drupal adds the matching paragraph type automatically.

The card types show their block through the block template (the **Rendered as a block** formatter), so a card looks the same as one placed with Layout Builder. Inline Entity Form saves these blocks as non-reusable, so this module also gives each block the view access of the paragraph that holds it.

### Card Row (config/optional)

**Card Row** (`card_row`) shows cards in an approved layout. The editor picks a **Layout** (`field_card_row_layout`), adds **Cards** (`field_card_row_cards`: Card Deck, Content Card or Image Card) and, for the side layouts, **Content beside the card** (`field_card_row_side`: one Create Content paragraph).

| Layout | Cards | Content beside the card |
| --- | --- | --- |
| Three cards | 3 | none (dropped on save) |
| Card on the left | 1 | required |
| Card on the right | 1 | required (comes first on phones) |

Saving checks these counts. On phones the row stacks into one column; in print it's kept on one page. Card Row is added only on sites that have all three card types.

Some field names still say "newsletter" because renaming a field means migrating its data; the names don't limit where the types can be used.

Also provides the Block, Content, Headers, Staff, Events and Featured paragraph categories (Paragraphs Editor Enhancements) and the `entity_references` view used by the Staff Information selector.

## Exported config

Files in `config/` have no `uuid` or `_core` keys. Paragraph types keep `icon_uuid` and the matching `file:file:…` dependency: that is the icon file's UUID, which Paragraphs uses to recreate the icon from `icon_default`.

`isueo_paragraphs_sync_shipped_config()` adds any config a site is missing and sets ownership of existing config to match these files. Update hooks call it after config is added or changed here.

## Existing newsletter sites

These paragraph types used to ship with the Newsletter module. On sites that already have them, `newsletter_update_10001()` and `newsletter_update_10002()` install this module without re-creating its config (the way a config import installs a module), so existing config and content stay as they are. They then change which module the config belongs to.

## Theming

- Image paragraph banners are the files in `images/` (file name = field value). Use `isueo_paragraphs_featured_image_url()` to get one. The Newsletter module keeps its own copies because emails already sent link to them.
- Article paragraphs get `section_headings` (the page's Section Heading anchors) from `isueo_paragraphs_section_headings()`. Newsletter uses `paragraph__featured_content__newsletter` for its "In This Issue" version.
- Section headings get an anchor id: `{slug}-{paragraph id}` (`isueo_paragraphs_section_heading_id()`). Don't change the format; existing links depend on it.
- `field--paragraph--field-section-heading.html.twig` is the plain default. A content type can supply its own version through a theme suggestion. Newsletter uses `field__paragraph__field_section_heading__newsletter`.
- Content-type-specific behavior (hero images, clover logo, print styles) stays in that content type's module.
