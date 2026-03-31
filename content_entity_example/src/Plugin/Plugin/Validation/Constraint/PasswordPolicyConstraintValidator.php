<?php

namespace Drupal\content_entity_example_\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Drupal\password_policy\PasswordPolicyValidatorInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;

class PasswordPolicyConstraintValidator extends ConstraintValidator implements ContainerInjectionInterface {

  protected PasswordPolicyValidatorInterface $validator;

  public function __construct(PasswordPolicyValidatorInterface $validator) {
    $this->validator = $validator;
  }

  /**
   * Create from container (inject service).
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('password_policy.validator')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function validate($value, Constraint $constraint) {
    if (empty($value)) {
      return;
    }

    if (!$this->validator->validate($value)) {
      $this->context->addViolation($constraint->message);
    }
  }

}
