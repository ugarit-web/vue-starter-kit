<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\SaveLocaleTranslationCapability;

/**
 * Validates the update of one Locale translation; its locale does not change.
 */
#[ForAction(SaveLocaleTranslationCapability::class)]
class UpdateLocaleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:255',
        ];
    }
}
