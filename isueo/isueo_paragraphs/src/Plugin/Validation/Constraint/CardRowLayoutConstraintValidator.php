<?php

namespace Drupal\isueo_paragraphs\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the IsueoCardRowLayout constraint.
 */
class CardRowLayoutConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate($items, Constraint $constraint): void {
    $paragraph = $items->getEntity();
    $layout = $paragraph->get('field_card_row_layout')->value ?: 'three_cards';
    $count = 0;
    foreach ($items as $item) {
      if ($item->entity || $item->target_id) {
        $count++;
      }
    }

    if ($items->getName() === 'field_card_row_cards') {
      if ($layout === 'three_cards' && $count !== 3) {
        $this->context->addViolation($constraint->threeCards);
      }
      elseif ($layout !== 'three_cards' && $count !== 1) {
        $this->context->addViolation($constraint->oneCard);
      }
    }
    elseif ($layout !== 'three_cards' && $count === 0) {
      $this->context->addViolation($constraint->sideContent);
    }
  }

}
