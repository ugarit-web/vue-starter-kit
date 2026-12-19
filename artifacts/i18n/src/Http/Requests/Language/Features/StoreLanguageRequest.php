<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\I18n\Features\Language\SaveLanguageFeature;
use Ugarit\Artifacts\I18n\Http\Requests\Language\LanguageRules;

/**
 * Validates payload for StoreLanguageRequest.
 */
#[ForAction(SaveLanguageFeature::class)]
class StoreLanguageRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name'];

    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            ...LanguageRules::attributes(),
            'name' => 'required|string|min:2|max:255',
        ];
    }
}
