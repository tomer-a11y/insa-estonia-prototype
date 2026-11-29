<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Validation\Constraint;

use Drupal\content_moderation\Plugin\Validation\Constraint\ModerationStateConstraintValidator;
use Drupal\Core\Entity\ContentEntityInterface;
use Symfony\Component\Validator\Constraint;

/**
 * Validates moderation states; new entities being synced keep theirs.
 *
 * Core's content importer validates every entity before saving it, and a new
 * entity always starts in the workflow's initial state. In the editorial
 * workflow, Draft can't move to Published directly (docs/SPEC.md, section 5),
 * so published sample content could never be imported. A new entity that is
 * being synced (core's content import, a migration) is not an editorial
 * action, so it may arrive in any state of its workflow. Everything else,
 * including every save from the user interface, gets core's full validation
 * (docs/DECISIONS.md, D11.3).
 */
final class ImportableModerationStateConstraintValidator extends ModerationStateConstraintValidator {

  /**
   * {@inheritdoc}
   *
   * @param \Drupal\Core\Field\FieldItemListInterface<\Drupal\Core\Field\FieldItemInterface> $value
   *   The moderation state field of the entity.
   * @param \Symfony\Component\Validator\Constraint $constraint
   *   The constraint.
   */
  public function validate($value, Constraint $constraint): void {
    $entity = $value->getEntity();
    if ($entity instanceof ContentEntityInterface
      && $entity->isNew()
      && $entity->isSyncing()
      && $this->moderationInformation->isModeratedEntity($entity)
      && !$value->isEmpty()) {
      $workflow = $this->moderationInformation->getWorkflowForEntity($entity);
      $state = (string) $value->first()?->get('value')->getValue();
      if ($workflow !== NULL && $workflow->getTypePlugin()->hasState($state)) {
        return;
      }
    }
    parent::validate($value, $constraint);
  }

}
