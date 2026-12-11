<?php

namespace Drupal\isueo_paragraphs;

use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Extension\ModuleUninstallValidatorInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\StringTranslation\TranslationInterface;

/**
 * Blocks uninstalling isueo_paragraphs while content still uses its types.
 *
 * Uninstalling deletes the paragraph types, which would delete that content.
 * Paragraphs whose host is already gone are not counted; hook_uninstall()
 * deletes those.
 */
class ParagraphsInUseUninstallValidator implements ModuleUninstallValidatorInterface {

  use StringTranslationTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Connection $database,
    TranslationInterface $string_translation,
  ) {
    $this->stringTranslation = $string_translation;
  }

  /**
   * {@inheritdoc}
   */
  public function validate($module) {
    if ($module !== 'isueo_paragraphs' || !$this->database->schema()->tableExists('paragraphs_item_field_data')) {
      return [];
    }

    // Host entities referenced by paragraphs of our types, by entity type.
    $parents = [];
    $rows = $this->database->select('paragraphs_item_field_data', 'p')
      ->fields('p', ['parent_type', 'parent_id'])
      ->condition('p.type', isueo_paragraphs_types(), 'IN')
      ->distinct()
      ->execute();
    foreach ($rows as $row) {
      if ($row->parent_type && $row->parent_id) {
        $parents[$row->parent_type][] = $row->parent_id;
      }
    }

    $in_use = 0;
    foreach ($parents as $entity_type_id => $ids) {
      if (!$this->entityTypeManager->hasDefinition($entity_type_id)) {
        continue;
      }
      $storage = $this->entityTypeManager->getStorage($entity_type_id);
      $id_key = $storage->getEntityType()->getKey('id');
      foreach (array_chunk($ids, 500) as $chunk) {
        $in_use += (int) $storage->getQuery()
          ->accessCheck(FALSE)
          ->condition($id_key, $chunk, 'IN')
          ->count()
          ->execute();
      }
    }

    if (!$in_use) {
      return [];
    }
    return [
      $this->formatPlural($in_use,
        '1 item of content (a node, block or paragraph) still uses Create Content, Section Heading, Staff Information or Embed Content paragraphs. Delete it before uninstalling.',
        '@count items of content (nodes, blocks or paragraphs) still use Create Content, Section Heading, Staff Information or Embed Content paragraphs. Delete them before uninstalling.'),
    ];
  }

}
