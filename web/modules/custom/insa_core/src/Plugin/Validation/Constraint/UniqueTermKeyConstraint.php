<?php

declare(strict_types=1);

namespace Drupal\insa_core\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * A term's field_key must be unique within its vocabulary.
 *
 * Core's UniqueField checks the whole entity type, but the same key may exist
 * in two vocabularies: "online" is both a service format and a city
 * (docs/SPEC.md, section 3).
 */
#[Constraint(
  id: 'InsaUniqueTermKey',
  label: new TranslatableMarkup('Unique term key within the vocabulary', [], ['context' => 'Validation']),
)]
final class UniqueTermKeyConstraint extends SymfonyConstraint {

  #[HasNamedArguments]
  public function __construct(
    mixed $options = NULL,
    public string $message = 'The key %key is already used by another term in this vocabulary.',
    ?array $groups = NULL,
    mixed $payload = NULL,
  ) {
    parent::__construct($options, $groups, $payload);
  }

}
