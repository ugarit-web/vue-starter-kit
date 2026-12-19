<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Locale.
 *
 * Addressed by an attached translation model, or by translated_locale_id + locale code.
 */
class DestroyLocaleTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $translated_locale_id  The translated locale.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $translated_locale_id = null,
        public ?string $locale = null,
    ) {}
}
