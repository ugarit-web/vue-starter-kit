<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Parcels\Language\Features;

use Heritage\Parcels\Parcel;

/**
 * The Language attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveLanguageParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $code  The code column.
     * @param  string|null  $native_name  The native_name column.
     * @param  bool|null  $ltr  The ltr column.
     * @param  bool|null  $active  The active column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $code = null,
        public ?string $native_name = null,
        public ?bool $ltr = null,
        public ?bool $active = null,
        public ?array $translations = null,
    ) {}
}
