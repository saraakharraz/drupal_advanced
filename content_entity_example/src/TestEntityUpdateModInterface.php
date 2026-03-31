<?php

declare(strict_types=1);

namespace Drupal\content_entity_example;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a test_entity_update_mod entity type.
 */
interface TestEntityUpdateModInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
