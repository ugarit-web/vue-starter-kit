<?php

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\LanguageFile;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\ImportLanguageFileCapability;

/**
 * Validates the JSON upload that replaces one language file.
 */
#[ForAction(ImportLanguageFileCapability::class)]
class ImportLanguageFileRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:2048'],
        ];
    }
}
