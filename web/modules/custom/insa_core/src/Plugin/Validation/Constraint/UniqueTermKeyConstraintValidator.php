<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Validation\Constraint;

use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates InsaUniqueTermKey: no other term of the vocabulary has the key.
 */
final class UniqueTermKeyConstraintValidator extends ConstraintValidator implements ContainerInjectionInterface {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static($container->get('entity_type.manager'));
  }

  /**
   * {@inheritdoc}
   */
  public function validate(mixed $value, Constraint $constraint): void {
    if (!$value instanceof FieldItemListInterface || !$constraint instanceof UniqueTermKeyConstraint || $value->isEmpty()) {
      return;
    }
    $term = $value->getEntity();
    $key = $value->getString();
    $query = $this->entityTypeManager->getStorage('taxonomy_term')->getQuery()
      ->accessCheck(FALSE)
      ->condition('vid', $term->bundle())
      ->condition('field_key', $key)
      ->range(0, 1);
    if (!$term->isNew()) {
      $query->condition('tid', $term->id(), '<>');
    }
    if ($query->count()->execute() > 0) {
      $this->context->addViolation($constraint->message, ['%key' => $key]);
    }
  }

}
