<?php

declare(strict_types = 1);

namespace Drupal\custom_article_tools\Entity;

/**
 * Marker interface for the Article content entity bundle.
 *
 * This interface does not define any additional methods, but it provides
 * a type-safe way to identify nodes of the "article" bundle in custom code.
 *
 * By using ArticleInterface in combination with the Article bundle class:
 * - Developers can use `instanceof ArticleInterface` checks instead of
 *   relying on bundle string comparisons.
 * - Future bundle-specific methods can be declared here and implemented
 *   in the Article class without breaking type consistency.
 * - Code that depends on the Article bundle can be more self-documenting
 *   and easier to maintain.
 */
interface ArticleInterface {
}
