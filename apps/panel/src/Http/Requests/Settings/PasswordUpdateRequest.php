<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Requests\Settings;

use Apps\Auth\Concerns\PasswordValidationRules;
use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Class PasswordUpdateRequest
 *
 * Validates password change submissions inside the panel security settings surface.
 */
class PasswordUpdateRequest extends FormRequest
{
    use PasswordValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => $this->currentPasswordRules(),
            'password' => $this->passwordRules(),
        ];
    }
}
