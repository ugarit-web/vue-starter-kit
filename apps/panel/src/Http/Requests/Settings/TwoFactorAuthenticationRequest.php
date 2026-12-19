<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Requests\Settings;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Fortify\InteractsWithTwoFactorState;

/**
 * Class TwoFactorAuthenticationRequest
 *
 * Guards access to two-factor authentication management state on the security settings page.
 */
class TwoFactorAuthenticationRequest extends FormRequest
{
    use InteractsWithTwoFactorState;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
