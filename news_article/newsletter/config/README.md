# Online Newsletter Module

Creates a content type for an online Newsletter -- helping to reduce the need for uploaded PDFs and making sure newsletter content is searchable and accessible.

## Requirements

This module requires the following modules (see `newsletter.info.yml`):

Contrib:

- [Paragraphs](https://www.drupal.org/project/paragraphs)
- [Paragraphs Editor Enhancements](https://www.drupal.org/project/paragraphs_ee)
- [Paragraphs Features](https://www.drupal.org/project/paragraphs_features)
- [Display Suite](https://www.drupal.org/project/ds)
- [Layout Builder Restrictions](https://www.drupal.org/project/layout_builder_restrictions)
- [Allowed Formats](https://www.drupal.org/project/allowed_formats)
- [Quick Node Clone](https://www.drupal.org/project/quick_node_clone)
- [Select (or other)](https://www.drupal.org/project/select_or_other)

ISUEO:

- [ISUEO Paragraphs](https://github.com/isueit/d8modules/tree/master/isueo/isueo_paragraphs) (shared Create Content, Section Heading, Staff Information and Embed Content paragraph types)
- [Layout Builder Base](https://github.com/isueit/d8modules/tree/master/layout_builder_base) (with Layout Builder Base Library)
- [ISUEO News Article](https://github.com/isueit/d8modules/tree/master/news_article/isueo_news_article) (installed automatically with this module)

Core: Node, Path, Text, Layout Builder, Block, Custom Block, Image, Taxonomy.

## Installation

Install as you would normally install a Drupal module.
For further information, see [Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

## Configuration

This module does not require configuration. When enabled, a Newsletter content type will be added to the menu. Paragraph categories, types and inclusion in the ISUEO News Article view block will also be added upon install.

## Maintainers

- Iowa State University Extension and Outreach Web Development Team