<?php

namespace Drupal\content_entity_example_\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;

/**
 * Checks password policy.
 *
 * @Constraint(
 *   id = "PasswordPolicyConstraint",
 *   label = @Translation("Password Policy", context = "Validation")
 * )
 */
class PasswordPolicyConstraint extends Constraint {

  public $message = 'The password does not satisfy the password policy.';

  /**
   * Links this constraint to its validator.
   */
  public function validatedBy() :string {
    return \Drupal\content_entity_example_\Plugin\Validation\Constraint\PasswordPolicyConstraintValidator::class;
  }
}
