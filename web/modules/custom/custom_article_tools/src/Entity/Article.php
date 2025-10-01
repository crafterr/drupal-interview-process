<?php

declare(strict_types = 1);

namespace Drupal\custom_article_tools\Entity;

use Drupal\node\Entity\Node;

/**
 * Defines the Article content entity bundle class.
 *
 * This class extends the core Node entity and implements the
 * ArticleInterface marker interface. It allows type-safe checks
 * (instanceof ArticleInterface) when working with nodes of type
 * "article" in custom logic.
 *
 * By providing a dedicated bundle class, we can:
 * - Distinguish Article nodes from other node types in code.
 * - Attach custom methods or helpers specific to the Article bundle.
 * - Improve clarity and maintainability when implementing
 *   bundle-specific features.
 */
class Article extends Node implements ArticleInterface {
}
