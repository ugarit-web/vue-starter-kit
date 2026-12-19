<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\SaveLanguageTranslationCapability;

/**
 * Validates the update of one Language translation; its locale does not change.
 */
#[ForAction(SaveLanguageTranslationCapability::class)]
class UpdateLanguageTranslationRequest extends FormRequest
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
