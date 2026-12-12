<?php

namespace Drupal\isueo_paragraphs\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Checks a Card Row's cards and side content match its layout.
 */
#[Constraint(
  id: 'IsueoCardRowLayout',
  label: new TranslatableMarkup('Card Row layout', [], ['context' => 'Validation']),
)]
class CardRowLayoutConstraint extends SymfonyConstraint {

  public $threeCards = 'Three cards needs exactly 3 cards.';

  public $oneCard = 'This layout needs exactly 1 card.';

  public $sideContent = 'Add the content to show beside the card, or choose Three cards.';

}
