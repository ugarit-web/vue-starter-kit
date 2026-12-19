<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Localization;

/**
 * Names kept literal in a translation line until the translator replaces them.
 *
 * `:model`, `:Model` and `:MODEL` are one name. `<model>` marks a wrapping replacement.
 * A longer name is distinct from the shorter one that begins it (`:model_singular`).
 */
final class Placeholders
{
    /**
     * The placeholder names in a line, lowercased and unique.
     *
     * @return list<string>
     */
    public static function names(string $value): array
    {
        preg_match_all('/:([A-Za-z_][A-Za-z0-9_]*)|<([A-Za-z_][A-Za-z0-9_]*)>/u', $value, $matches);

        $names = [];

        foreach ([...$matches[1], ...$matches[2]] as $name) {
            if ($name === '') {
                continue;
            }

            $names[strtolower($name)] = strtolower($name);
        }

        return array_values($names);
    }

    /**
     * Names present in the original line and missing from the edited one.
     *
     * @return list<string>
     */
    public static function missing(string $baseline, string $value): array
    {
        return array_values(array_diff(self::names($baseline), self::names($value)));
    }

    /**
     * Whether a plural line gained or lost a `|` segment.
     */
    public static function pluralChanged(string $baseline, string $value): bool
    {
        if (! str_contains($baseline, '|')) {
            return false;
        }

        return substr_count($baseline, '|') !== substr_count($value, '|');
    }
}
