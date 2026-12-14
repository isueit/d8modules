<?php

namespace Drupal\isueo_booklet\Controller;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;
use Drupal\node\NodeInterface;

/**
 * The whole booklet on one page, for printing.
 */
class BookletPrintController extends ControllerBase {

  /**
   * Title callback.
   */
  public function title(NodeInterface $node) {
    return $this->t('Print: @title', ['@title' => $node->label()]);
  }

  /**
   * Builds the cover, printed contents and every visible page in order.
   */
  public function view(NodeInterface $node) {
    $cache = CacheableMetadata::createFromObject($node);
    // Same pages the website shows this viewer, so editors see unpublished ones.
    $visible = isueo_booklet_visible_outline($node, $cache);

    $toc = [];
    if ($node->get('field_booklet_toc')->value) {
      $toc = isueo_booklet_toc($visible, isueo_booklet_nav_depth($node));
      $this->linkToSections($toc);
    }

    $pages = [];
    foreach ($visible as $id => $item) {
      $pages[] = [
        'anchor' => 'isueo-booklet-print-' . $id,
        'title' => $item['page']->label(),
        'depth' => $item['depth'],
        'content' => $item['page']->get('field_add_booklet_content')->view('default'),
      ];
    }

    $style = $node->get('field_booklet_cover_style')->value ?: 'text';
    $cover_field = [
      'image' => 'field_booklet_cover_image',
      'mosaic' => 'field_booklet_cover_mosaic',
      'designed' => 'field_booklet_cover_designed',
    ][$style] ?? NULL;
    // A picture cover with no picture falls back to text only.
    if ($cover_field && $node->get($cover_field)->isEmpty()) {
      $style = 'text';
      $cover_field = NULL;
    }

    $build = [
      '#theme' => 'isueo_booklet_print',
      '#title' => $node->label(),
      '#subtitle' => $node->get('field_booklet_subtitle')->value,
      '#date' => \Drupal::service('date.formatter')->format($node->getCreatedTime(), 'custom', 'F Y'),
      '#intro' => $node->get('field_booklet_intro')->isEmpty() ? NULL : $node->get('field_booklet_intro')->view(['label' => 'hidden']),
      '#logos' => isueo_booklet_media_image($node, 'field_booklet_cover_logos', 'eager'),
      '#cover_style' => $style,
      '#cover_fit' => $node->get('field_booklet_cover_fit')->value ?: 'fill',
      '#cover_images' => $cover_field ? isueo_booklet_media_image($node, $cover_field, 'eager') : NULL,
      '#wordmark' => $this->wordmark(),
      '#toc' => $toc,
      '#pages' => $pages,
      '#back_url' => $node->toUrl()->toString(),
      '#attached' => [
        'library' => ['isueo_booklet/print'],
        'html_head' => [[$this->pageMarks($node->label(), $node->get('field_booklet_subtitle')->value), 'isueo_booklet_print_marks']],
      ],
    ];
    // Load the footer logo with the page; fetched only at print time, it can miss the sheets.
    if ($logo = theme_get_setting('logo.url')) {
      $build['#attached']['html_head'][] = [[
        '#tag' => 'link',
        '#attributes' => ['rel' => 'preload', 'as' => 'image', 'href' => $logo],
      ], 'isueo_booklet_print_logo'];
    }
    // The footer logo follows the theme's logo setting.
    $cache->addCacheTags(['config:system.theme.global', 'config:' . \Drupal::theme()->getActiveTheme()->getName() . '.settings']);
    $cache->applyTo($build);
    return $build;
  }

  /**
   * Header text and footer logo for each sheet; CSS can't read them from the page.
   */
  protected function pageMarks($title, $subtitle) {
    $header = $this->cssString($title) . ($subtitle ? ' "\\A " ' . $this->cssString($subtitle) : '');
    $css = '@top-left { content: ' . $header . '; }';
    // The logo from the theme header, as on the website.
    if ($logo = theme_get_setting('logo.url')) {
      $css .= ' @bottom-left { background-image: url(' . $this->cssString($logo) . '); }';
    }
    return [
      '#tag' => 'style',
      '#value' => Markup::create('@media print { @page isueo-booklet { ' . $css . ' } }'),
    ];
  }

  /**
   * Quotes text as a CSS string; \3c keeps "</style>" out of the tag.
   */
  protected function cssString($text) {
    return '"' . strtr($text, ['\\' => '\\\\', '"' => '\\"', "\n" => ' ', "\r" => ' ', '<' => '\\3c ']) . '"';
  }

  /**
   * URL of the theme's white Extension and Outreach wordmark, if it has one.
   */
  protected function wordmark() {
    $themes = \Drupal::service('extension.list.theme');
    if (!$themes->exists('iastate_theme')) {
      return NULL;
    }
    $path = $themes->getPath('iastate_theme') . '/images/isueo-wordmark.svg';
    return file_exists(DRUPAL_ROOT . '/' . $path) ? base_path() . $path : NULL;
  }

  /**
   * Points contents items at the page's section in this document.
   */
  protected function linkToSections(array &$items) {
    foreach ($items as &$item) {
      $item['url'] = '#isueo-booklet-print-' . $item['id'];
      $this->linkToSections($item['below']);
    }
  }

}
