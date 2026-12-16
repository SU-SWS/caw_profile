<?php

namespace Drupal\caw_profile_helper;

use Drupal\book\BookInterface;
use Drupal\stanford_fields\Service\StanfordFieldsBookManager;

/**
 * Book manager service override.
 *
 * Extends the stanford_fields book manager so that its behavior, and any new
 * or changed methods in the book module, are inherited. The parent constructor
 * is never overridden so changes to its arguments don't break this service.
 *
 * @see \Drupal\caw_profile_helper\CawProfileHelperServiceProvider::alter()
 */
class BookManager extends StanfordFieldsBookManager {

  /**
   * Boolean flag when loading all tree data.
   *
   * @var bool
   */
  protected $loadAllData = FALSE;

  /**
   * Get the current page's book node or the current node if in the book.
   *
   * @param bool $return_current_page
   *   True to get the current page's node, false to get the top level node.
   *
   * @return \Drupal\node\NodeInterface|null
   *   The node entity or null if not in a book.
   *
   * @throws \Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException
   * @throws \Drupal\Component\Plugin\Exception\PluginNotFoundException
   */
  public static function getSubsiteNode($return_current_page = FALSE) {
    $cache = \Drupal::cache('memory');
    $cid = __METHOD__;
    if ($cached = $cache->get($cid)) {
      $node = $cached->data;
    }
    else {
      try {
        $node = \Drupal::routeMatch()->getParameter('node');
      }
      catch (\Throwable $e) {
        $node = FALSE;
      }
      // Only cache a found node, since this can be called before the route
      // is resolved.
      if ($node) {
        $cache->set($cid, $node);
      }
    }

    // Ensure the request stack gave us the node entity and that the current
    // node exists in a book.
    if ($node instanceof BookInterface && !empty($node->getBook()['bid'])) {
      if ($return_current_page) {
        return $node;
      }

      return \Drupal::entityTypeManager()->getStorage('node')
        ->load($node->getBook()['bid']);
    }
  }

  /**
   * {@inheritDoc}
   *
   * Override Core's book method to display the entire book tree.
   */
  public function bookTreeAllData(int $bid, ?array $link = NULL, ?int $max_depth = NULL, ?int $min_depth = NULL, bool $expanded = FALSE): array {
    $this->loadAllData = TRUE;
    $data = parent::bookTreeAllData($bid, $link, $max_depth, $min_depth, $expanded);
    $this->loadAllData = FALSE;
    return $data;
  }

  /**
   * {@inheritDoc}
   *
   * Override Core's book method to display the entire book tree.
   */
  protected function bookTreeBuild(int|string $bid, array $parameters = []): array {
    if ($this->loadAllData) {
      unset($parameters['expanded']);
    }
    return parent::bookTreeBuild($bid, $parameters);
  }

}
