<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Http\Requests\Locale;

use Heritage\Validation\Rule;
use Heritage\Validation\Rules\Unique;

/**
 * A locale is unique per language and country among live rows, including when the country is null.
 * MySQL cannot store that partial index, so the form enforces it too.
 */
final class LocaleRules
{
    /**
     * @param  mixed  $ignore  The locale being updated.
     * @return array<string, mixed>
     */
    public static function attributes(mixed $languageId, mixed $countryId, mixed $ignore = null): array
    {
        return [
            'language_id' => ['required', 'integer', Rule::exists('languages', 'id')->withoutTrashed(), self::uniquePair($languageId, $countryId, $ignore)],
            'country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')->withoutTrashed()],
            'default' => ['required', 'boolean'],
            'active' => ['required', 'boolean'],
        ];
    }

    public static function uniquePair(mixed $languageId, mixed $countryId, mixed $ignore = null): Unique
    {
        $rule = Rule::unique('locales', 'language_id')->withoutTrashed();

        if ($countryId === null || $countryId === '') {
            $rule->whereNull('country_id');
        } else {
            $rule->where('country_id', $countryId);
        }

        if ($ignore !== null && $ignore !== '') {
            $rule->ignore($ignore);
        }

        return $rule;
    }
}
