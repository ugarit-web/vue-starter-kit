<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile;

use Heritage\Parcels\Parcel;

/**
 * The language file to show. The locale is the attached model.
 */
class ShowLanguageFileParcel extends Parcel
{
    public function __construct(
        public ?string $key = null,
    ) {}
}
