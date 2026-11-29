<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Validation\Constraint;

use Drupal\content_moderation\Plugin\Validation\Constraint\ModerationStateConstraint;

/**
 * Core's moderation state constraint, which also lets content be imported.
 *
 * ContentModelHooks::validationConstraintAlter() puts this class in place of
 * core's ModerationState constraint. Its validator exempts only new entities
 * that are being synced, such as the site recipe's sample content
 * (docs/DECISIONS.md, D11.3). It is not a plugin of its own.
 */
final class ImportableModerationStateConstraint extends ModerationStateConstraint {

}
