<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Settings\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Capabilities\Settings\SetLocaleCapability;
use Ugarit\Artifacts\L10n\Rules\LocaleCodeExists;

/**
 * Validates payload for SetLocaleRequest.
 */
#[ForAction(SetLocaleCapability::class)]
class SetLocaleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', new LocaleCodeExists],
        ];
    }
}
