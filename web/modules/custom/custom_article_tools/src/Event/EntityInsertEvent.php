<?php

declare(strict_types=1);

namespace Drupal\custom_article_tools\Event;

use Drupal\Component\EventDispatcher\Event;
use Drupal\Core\Entity\EntityInterface;

/**
 * Defines a custom event that is dispatched when an entity is inserted.
 *
 * This event wraps an entity instance and allows other parts of the system
 * to subscribe and react when a new entity has been created.
 *
 * @see \Drupal\custom_article_tools\EventSubscriber\EntityInsertSubscriber
 */
class EntityInsertEvent extends Event {

  /**
   * The event name used for dispatching and subscribing.
   *
   * @var string
   */
  public const NAME = 'custom_article_tools.entity.inserted';

  /**
   * The inserted entity.
   *
   * @var \Drupal\Core\Entity\EntityInterface
   */
  protected EntityInterface $entity;

  /**
   * Constructs a new EntityInsertEvent object.
   *
   * @param \Drupal\Core\Entity\EntityInterface $entity
   *   The entity that has just been inserted.
   */
  public function __construct(EntityInterface $entity) {
    $this->entity = $entity;
  }

  /**
   * Gets the inserted entity.
   *
   * @return \Drupal\Core\Entity\EntityInterface
   *   The inserted entity instance.
   */
  public function getEntity(): EntityInterface {
    return $this->entity;
  }

}
