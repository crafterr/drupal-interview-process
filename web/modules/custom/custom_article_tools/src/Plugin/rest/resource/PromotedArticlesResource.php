<?php

declare(strict_types=1);

namespace Drupal\custom_article_tools\Plugin\rest\resource;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\node\NodeInterface;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Represents Promoted Articles records as resources.
 *
 * @RestResource (
 *   id = "custom_article_tools_promoted_articles",
 *   label = @Translation("Promoted Articles"),
 *   uri_paths = {
 *      "canonical" = "/api/articles/promoted"
 *    }
 * )
 */
final class PromotedArticlesResource extends ResourceBase {

  /**
   * {@inheritdoc}
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    array $serializer_formats,
    LoggerInterface $logger,
    protected EntityTypeManagerInterface $entityTypeManager
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->getParameter('serializer.formats'),
      $container->get('logger.factory')->get('custom_article_tools'),
      $container->get('entity_type.manager')
    );
  }

  /**
   * GET /api/articles/promoted
   *
   * Returns [{ id, title, created }, ...] for Article nodes where
   * field_promote_newsletter = TRUE.
   */
  public function get(): ResourceResponse {
    // Build an entity query for published 'article' nodes with 'field_promote_newsletter' set to TRUE.
    $query = \Drupal::entityQuery('node')
      ->condition('status', 1)
      ->condition('type', 'article')
      ->condition('field_promote_newsletter', 1)
      ->sort('created', 'DESC')
      ->accessCheck(TRUE);

    $nids = $query->execute();

    /** @var \Drupal\node\NodeInterface[] $nodes */
    // Load the node entities for the returned IDs.
    $nodes = $this->entityTypeManager->getStorage('node')->loadMultiple($nids);

    // Build the response data: an array of id, title, and created timestamp for each node.
    $data = array_map(static function (NodeInterface $node): array {
      return [
        'id'      => (int) $node->id(),
        'title'   => $node->label(),
        'created' => \Drupal::service('date.formatter')->format(
          $node->getCreatedTime(),
          'custom',
          'Y-m-d H:i:s'
        ),
      ];
    }, $nodes);

    // Create the REST resource response with the data and a 200 OK status.
    $response = new ResourceResponse($data, 200);

    // Add cache metadata so the response is cached with the 'node_list' tag.
    $cache = (new CacheableMetadata())
      ->setCacheTags(['node_list']);
    $response->addCacheableDependency($cache);

    // Return the response to the API consumer.
    return $response;
  }

}
