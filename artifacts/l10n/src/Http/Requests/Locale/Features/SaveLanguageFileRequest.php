<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Features\Locale\SaveLanguageFileFeature;

/**
 * Validates the lines changed from the key-value editor.
 */
#[ForAction(SaveLanguageFileFeature::class)]
class SaveLanguageFileRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lines' => ['present', 'array'],
            'lines.*.key' => ['required', 'string', 'max:200', 'regex:/^[A-Za-z0-9_-]+(\.[A-Za-z0-9_-]+)*$/'],
            'lines.*.value' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
