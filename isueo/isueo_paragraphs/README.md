# ISUEO Paragraphs

Shared paragraph types for ISUEO content types, so modules such as Newsletter and Booklet can use the same components without depending on each other.

| Paragraph type | Machine name | Fields |
| --- | --- | --- |
| Create Content | `create_content` | `field_create_content_title`, `field_create_content_body` |
| Section Heading | `section_heading` | `field_section_heading` |
| Staff Information | `staff_information` | `field_staff_selector` |
| Embed Content | `embed_content` | `field_embed_block` (code_embed format) |

Also provides the Content, Headers and Staff paragraph categories (Paragraphs Editor Enhancements) and the `entity_references` view used by the Staff Information selector.

## Config is in config/optional

Sites that already had these from the Newsletter module keep their existing config: installing this module skips any item that already exists. `newsletter_update_10001()` installs this module on those sites and changes which module the config belongs to.

## Theming

- Section headings get an anchor id: `{slug}-{paragraph id}` (`isueo_paragraphs_section_heading_id()`). Don't change the format; existing links depend on it.
- `field--paragraph--field-section-heading.html.twig` is the plain default. A content type can supply its own version through a theme suggestion. Newsletter uses `field__paragraph__field_section_heading__newsletter`.
- Content-type-specific behavior (hero images, clover logo, print styles) stays in that content type's module.
