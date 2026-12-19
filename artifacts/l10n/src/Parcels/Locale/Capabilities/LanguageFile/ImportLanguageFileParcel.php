<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile;

use Heritage\Parcels\Parcel;

/**
 * A JSON document replacing the overlay of one language file.
 *
 * @param  array<string, mixed>|null  $lines  Dotted or nested lines.
 */
class ImportLanguageFileParcel extends Parcel
{
    public function __construct(
        public ?string $key = null,
        public ?array $lines = null,
    ) {}
}
