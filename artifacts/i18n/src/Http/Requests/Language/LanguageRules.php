<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Http\Requests\Language;

use Heritage\Validation\Rule;
use Heritage\Validation\Rules\Unique;

/**
 * Column lengths and the live-row unique code. The same rules run on MySQL, which has no partial indexes.
 */
final class LanguageRules
{
    /**
     * @param  mixed  $ignore  The language being updated.
     * @return array<string, mixed>
     */
    public static function attributes(mixed $ignore = null): array
    {
        return [
            'code' => ['required', 'string', 'max:10', self::uniqueCode($ignore)],
            'native_name' => ['required', 'string', 'max:100'],
            'font' => ['nullable', 'string', 'max:100'],
            'ltr' => ['required', 'boolean'],
            'active' => ['required', 'boolean'],
        ];
    }

    public static function uniqueCode(mixed $ignore = null): Unique
    {
        $rule = Rule::unique('languages', 'code')->withoutTrashed();

        if ($ignore !== null && $ignore !== '') {
            $rule->ignore($ignore);
        }

        return $rule;
    }
}
