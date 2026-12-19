<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\DestroyLanguageTranslationCapability;

/**
 * Validates the deletion of one Language translation, confirmed by typing its name.
 */
#[ForAction(DestroyLanguageTranslationCapability::class)]
class DestroyLanguageTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('language_translation');

        return [
            'name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->name] : []),
            ],
        ];
    }
}
