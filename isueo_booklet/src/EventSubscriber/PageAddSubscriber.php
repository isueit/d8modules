<?php

namespace Drupal\isueo_booklet\EventSubscriber;

use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Sends the Booklet Page add form to the Booklets list without a booklet.
 */
class PageAddSubscriber implements EventSubscriberInterface {

  use StringTranslationTrait;

  public function __construct(
    protected RouteMatchInterface $routeMatch,
    protected MessengerInterface $messenger,
  ) {}

  /**
   * Redirects node/add/isueo_booklet_page when ?booklet= isn't valid.
   *
   * The route is node.add; entity.node.add_form is its alias.
   */
  public function onRequest(RequestEvent $event) {
    if (!$event->isMainRequest() || !in_array($this->routeMatch->getRouteName(), ['node.add', 'entity.node.add_form'], TRUE)) {
      return;
    }
    $type = $this->routeMatch->getParameter('node_type');
    if (($type?->id() ?? $type) !== 'isueo_booklet_page' || isueo_booklet_page_add_context()) {
      return;
    }
    $this->messenger->addWarning($this->t('Choose a booklet to add a page to.'));
    $url = Url::fromRoute('system.admin_content', [], ['query' => ['type' => 'isueo_booklet']]);
    $event->setResponse(new RedirectResponse($url->toString()));
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    // After routing and access checks (priority 32).
    return [KernelEvents::REQUEST => ['onRequest', 0]];
  }

}
