<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\SaveLocaleTranslationCapability;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Validates the translation of a Locale for one locale, which it must not have yet.
 */
#[ForAction(SaveLocaleTranslationCapability::class)]
class StoreLocaleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $locale = $this->route('locale');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($locale) {
                    if ($locale instanceof Locale && $locale->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => 'required|string|min:2|max:255',
        ];
    }
}
