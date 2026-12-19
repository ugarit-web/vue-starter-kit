<?php

namespace Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\I18n\Capabilities\Language\SaveLanguageCapability;
use Ugarit\Artifacts\I18n\Http\Requests\Language\LanguageRules;

/**
 * Validates payload for UpdateLanguageRequest.
 */
#[ForAction(SaveLanguageCapability::class)]
class UpdateLanguageRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return LanguageRules::attributes($this->route('language'));
    }
}
