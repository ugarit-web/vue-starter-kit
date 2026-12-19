<?php

namespace Ugarit\Artifacts\L10n\Rules;

use Closure;
use Heritage\Contracts\Validation\ValidationRule;
use Ugarit\Artifacts\L10n\Models\Locale;

class LocaleCodeExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string): void  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail(__('The :attribute must be a valid locale code.'));

            return;
        }
        [$languageCode, $countryCode] = array_pad(
            explode('-', trim($value)),
            2,
            null
        );
        if (! $languageCode) {
            $fail(__('The :attribute format is invalid.'));

            return;
        }
        $exists = Locale::query()
            ->whereHas('language', function ($query) use ($languageCode) {
                $query->where('code', $languageCode);
            })
            ->when(
                $countryCode,
                function ($query) use ($countryCode) {
                    $query->whereHas('country', function ($q) use ($countryCode) {
                        $q->where('code', $countryCode);
                    });
                }
            )
            ->exists();
        if (! $exists) {
            $fail(__('The selected :attribute is invalid.'));
        }
    }
}
