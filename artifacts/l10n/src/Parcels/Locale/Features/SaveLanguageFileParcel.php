<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Features;

use Heritage\Parcels\Parcel;

/**
 * The lines of one language file that the form changed.
 *
 * Each item is `['key' => '...', 'value' => '...'|null]`. Omitted keys stay as they are.
 * A null value removes that key's overlay.
 *
 * @param  list<array{key?: string, value?: string|null}>|null  $lines
 */
class SaveLanguageFileParcel extends Parcel
{
    public function __construct(
        public ?string $key = null,
        public ?array $lines = null,
    ) {}
}
