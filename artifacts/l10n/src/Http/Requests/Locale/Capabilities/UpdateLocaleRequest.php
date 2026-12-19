<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Capabilities\Locale\SaveLocaleCapability;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\LocaleRules;

/**
 * Validates payload for UpdateLocaleRequest.
 */
#[ForAction(SaveLocaleCapability::class)]
class UpdateLocaleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return LocaleRules::attributes($this->input('language_id'), $this->input('country_id'), $this->route('locale'));
    }
}
