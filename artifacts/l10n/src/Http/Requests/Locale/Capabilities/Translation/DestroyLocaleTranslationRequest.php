<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\DestroyLocaleTranslationCapability;

/**
 * Validates the deletion of one Locale translation, confirmed by typing its name.
 */
#[ForAction(DestroyLocaleTranslationCapability::class)]
class DestroyLocaleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('locale_translation');

        return [
            'name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->name] : []),
            ],
        ];
    }
}
