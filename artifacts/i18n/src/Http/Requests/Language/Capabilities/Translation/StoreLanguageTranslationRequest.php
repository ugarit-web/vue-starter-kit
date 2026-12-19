<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\SaveLanguageTranslationCapability;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Validates the translation of a Language for one locale, which it must not have yet.
 */
#[ForAction(SaveLanguageTranslationCapability::class)]
class StoreLanguageTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $language = $this->route('language');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($language) {
                    if ($language instanceof Language && $language->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => 'required|string|min:2|max:255',
        ];
    }
}
