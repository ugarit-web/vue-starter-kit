<?php

declare(strict_types=1);

namespace Apps\Auth\Concerns;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Validation\Rules\Password;

/**
 * Trait PasswordValidationRules
 *
 * Shared password validation rule definitions reused by authentication
 * actions and panel security settings requests.
 */
trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate new passwords.
     *
     * @return array<int, Password|ValidationRule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', Password::default(), 'confirmed'];
    }

    /**
     * Get the validation rules used to validate the current password.
     *
     * @return array<int, Password|ValidationRule|array<mixed>|string>
     */
    protected function currentPasswordRules(): array
    {
        return ['required', 'string', 'current_password'];
    }
}
