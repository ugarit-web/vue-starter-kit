<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Language.
 *
 * Addressed by an attached translation model, or by language_id + locale code.
 */
class DestroyLanguageTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $language_id  The translated language.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $language_id = null,
        public ?string $locale = null,
    ) {}
}
