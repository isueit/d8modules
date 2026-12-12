<?php

namespace Drupal\isueo_paragraphs\EventSubscriber;

use Drupal\block_content\BlockContentEvents;
use Drupal\block_content\Event\BlockContentGetDependencyEvent;
use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Gives card blocks the view access of the paragraph that holds them.
 *
 * Inline Entity Form saves these blocks as non-reusable, and Drupal denies
 * access to a non-reusable block unless something names what it belongs to.
 */
class BlockContentDependencySubscriber implements EventSubscriberInterface {

  /**
   * Paragraph fields that hold a block, keyed by paragraph type.
   */
  const FIELDS = [
    'card_blocks' => 'field_card_block',
    'content_card' => 'field_content_card',
    'feature_with_large_image_block' => 'field_feature_large_image_block',
    'image_card' => 'field_image_card',
  ];

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected EntityFieldManagerInterface $entityFieldManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [BlockContentEvents::BLOCK_CONTENT_GET_DEPENDENCY => 'onGetDependency'];
  }

  /**
   * Sets the paragraph that references the block as its access dependency.
   */
  public function onGetDependency(BlockContentGetDependencyEvent $event) {
    $block = $event->getBlockContentEntity();
    if ($block->isNew()) {
      return;
    }
    $storage = $this->entityTypeManager->getStorage('paragraph');
    $field_map = $this->entityFieldManager->getFieldMap()['paragraph'] ?? [];
    foreach (self::FIELDS as $type => $field_name) {
      if (!isset($field_map[$field_name])) {
        continue;
      }
      $ids = $storage->getQuery()
        ->accessCheck(FALSE)
        ->condition('type', $type)
        ->condition($field_name, $block->id())
        ->range(0, 1)
        ->execute();
      if ($ids) {
        $event->setAccessDependency($storage->load(reset($ids)));
        return;
      }
    }
  }

}
