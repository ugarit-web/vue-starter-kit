<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Language for one locale.
 *
 * Addressed by an attached translation model, or by language_id + locale code.
 */
class SaveLanguageTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $language_id  The translated language.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $name  Translated name.
     */
    public function __construct(
        public ?int $language_id = null,
        public ?string $locale = null,
        public ?string $name = null,
    ) {}
}
