<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Contracts\Repositories\LanguageFile;

use Heritage\Contracts\Repositories\RepositoryInterface;
use Ugarit\Artifacts\L10n\Localization\LanguageFile;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Reading and writing the language files of a locale's language.
 */
interface LanguageFileRepositoryInterface extends RepositoryInterface
{
    /**
     * The language code whose files this locale edits (`ar` for `ar` and for `ar-PS`).
     */
    public function languageCode(Locale $locale): string;

    /**
     * Every language file of the locale's language, without its lines.
     *
     * @return list<LanguageFile>
     */
    public function catalog(Locale $locale): array;

    /**
     * One file with its lines, or null when the key is not a file of this language.
     */
    public function find(Locale $locale, string $key): ?LanguageFile;

    /**
     * Placeholder names an edited value would drop. An unknown file or a bad key is an error entry.
     *
     * @param  array<string, string|null>  $lines  Dotted key to the new value; null reverts the overlay.
     * @return array<string, string> Errors keyed `lines.{key}`.
     */
    public function placeholderErrors(Locale $locale, string $key, array $lines): array;

    /**
     * Replace the overlay with the uploaded lines. A line equal to the packaged one is not stored.
     * A packaged line missing from the upload loses its overlay and shows the packaged text again.
     */
    public function replace(Locale $locale, string $key, array $lines): LanguageFile;

    /**
     * Write one overlay line. Null removes it. A value equal to the packaged line removes it too.
     */
    public function saveLine(Locale $locale, string $key, string $line, ?string $value): LanguageFile;
}
