<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\L10n\Capabilities\Locale\DestroyLocaleCapability;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Validates the deletion of a locale, confirmed by typing its id.
 */
#[ForAction(DestroyLocaleCapability::class)]
class DestroyLocaleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * id of the locale being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $locale = $this->route('locale');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($locale instanceof Locale ? [(string) $locale->id] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}
