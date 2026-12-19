<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Features\Locale\SaveLocaleFeature;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\LocaleRules;

/**
 * Validates payload for UpdateLocaleRequest.
 */
#[ForAction(SaveLocaleFeature::class)]
class UpdateLocaleRequest extends FormRequest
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
            ...LocaleRules::attributes($this->input('language_id'), $this->input('country_id'), $this->route('locale')),
            'name' => 'required|string|min:2|max:255',
        ];
    }
}
