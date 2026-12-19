<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\I18n\Capabilities\Language\DestroyLanguageCapability;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Validates the deletion of a language, confirmed by typing its id.
 */
#[ForAction(DestroyLanguageCapability::class)]
class DestroyLanguageRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * id of the language being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $language = $this->route('language');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($language instanceof Language ? [(string) $language->id] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}
