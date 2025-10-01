<?php

declare(strict_types=1);

namespace Drupal\custom_article_tools\EventSubscriber;

use Drupal\custom_article_tools\Entity\ArticleInterface;
use Drupal\custom_article_tools\Event\EntityInsertEvent;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Subscribes to the custom EntityInsertEvent for Article nodes.
 *
 * When a new Article entity is inserted, this subscriber writes a watchdog
 * log entry with the Article title and ID.
 */
final class ArticleInsertSubscriber implements EventSubscriberInterface {

  /**
   * Logger channel used to write messages for this module.
   *
   * @var \Drupal\Core\Logger\LoggerChannelInterface
   */
  protected LoggerChannelInterface $logger;

  /**
   * Constructs a new ArticleInsertSubscriber object.
   *
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $loggerFactory
   *   The logger channel factory service.
   */
  public function __construct(LoggerChannelFactoryInterface $loggerFactory) {
    $this->logger = $loggerFactory->get('custom_article_tools');
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      EntityInsertEvent::NAME => 'onEntityInsert',
    ];
  }

  /**
   * Reacts to the EntityInsertEvent.
   *
   * Logs a watchdog notice when a new Article node is created.
   *
   * @param \Drupal\custom_article_tools\Event\EntityInsertEvent $event
   *   The custom entity insert event containing the entity.
   */
  public function onEntityInsert(EntityInsertEvent $event): void {
    $entity = $event->getEntity();

    if ($entity instanceof ArticleInterface) {
      $this->logger->notice(
        'New Article created: @title (ID: @id)',
        [
          '@title' => $entity->label(),
          '@id' => $entity->id(),
        ]
      );
    }
  }

}
