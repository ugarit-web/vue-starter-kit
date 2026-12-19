<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Requests\Settings;

use Apps\Auth\Concerns\PasswordValidationRules;
use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Class ProfileDeleteRequest
 *
 * Validates current password confirmation prior to account deletion.
 */
class ProfileDeleteRequest extends FormRequest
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
            'password' => $this->currentPasswordRules(),
        ];
    }
}
