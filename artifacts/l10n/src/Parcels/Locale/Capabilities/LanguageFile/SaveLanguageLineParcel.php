<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile;

use Heritage\Parcels\Parcel;

/**
 * One line of a language file. A null value removes the overlay for that key.
 */
class SaveLanguageLineParcel extends Parcel
{
    public function __construct(
        public ?string $key = null,
        public ?string $line = null,
        public ?string $value = null,
    ) {}
}
