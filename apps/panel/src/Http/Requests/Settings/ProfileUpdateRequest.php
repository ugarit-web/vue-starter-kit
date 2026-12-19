<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Requests\Settings;

use Apps\Auth\Concerns\ProfileValidationRules;
use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Class ProfileUpdateRequest
 *
 * Validates profile update submissions inside the panel settings surface.
 */
class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->profileRules($this->user()->id);
    }
}
