<?php

namespace Drupal\isueo_paragraphs\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\Plugin\Field\FieldFormatter\EntityReferenceEntityFormatter;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Renders referenced block content inside the block template.
 *
 * Card styling lives in block templates (block--content-card etc.), so a
 * card in a paragraph looks the same as one placed with Layout Builder.
 */
#[FieldFormatter(
  id: 'isueo_block_content_block',
  label: new TranslatableMarkup('Rendered as a block'),
  field_types: ['entity_reference'],
)]
class BlockContentBlockFormatter extends EntityReferenceEntityFormatter {

  /**
   * {@inheritdoc}
   */
  public static function isApplicable(FieldDefinitionInterface $field_definition) {
    return $field_definition->getFieldStorageDefinition()->getSetting('target_type') === 'block_content';
  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = parent::viewElements($items, $langcode);
    foreach ($elements as $delta => $element) {
      $block = $element['#block_content'] ?? NULL;
      if (!$block) {
        continue;
      }
      $plugin_id = 'inline_block:' . $block->bundle();
      $elements[$delta] = [
        '#theme' => 'block',
        '#attributes' => [],
        '#configuration' => [
          'id' => $plugin_id,
          'label' => $block->label(),
          'label_display' => FALSE,
          'provider' => 'block_content',
        ],
        '#plugin_id' => $plugin_id,
        '#base_plugin_id' => 'inline_block',
        '#derivative_plugin_id' => $block->bundle(),
        'content' => $element,
      ];
    }
    return $elements;
  }

}
