<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Locale for one locale.
 *
 * Addressed by an attached translation model, or by translated_locale_id + locale code.
 */
class SaveLocaleTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $translated_locale_id  The translated locale.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $name  Translated name.
     */
    public function __construct(
        public ?int $translated_locale_id = null,
        public ?string $locale = null,
        public ?string $name = null,
    ) {}
}
