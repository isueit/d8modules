<?php

namespace Drupal\newsletter\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Hook\Order\Order;

/**
 * Hook implementations for the newsletter module that need ordering.
 */
class NewsletterHooks {

  /**
   * Implements hook_form_node_form_alter().
   *
   * Runs last so exclude_node_title has already added its checkbox, which is
   * then restricted on newsletter forms. See
   * _newsletter_restrict_exclude_node_title().
   */
  #[Hook('form_node_form_alter', order: Order::Last)]
  public function formNodeFormAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    if (in_array($form_id, ['node_newsletter_form', 'node_newsletter_edit_form'], TRUE)) {
      _newsletter_restrict_exclude_node_title($form);
    }
  }

}
