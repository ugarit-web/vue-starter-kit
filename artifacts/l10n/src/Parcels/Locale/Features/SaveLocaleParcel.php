<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Features;

use Heritage\Parcels\Parcel;

/**
 * The Locale attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveLocaleParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $language_id  The language_id column.
     * @param  int|null  $country_id  The country_id column.
     * @param  bool|null  $default  The default column.
     * @param  bool|null  $active  The active column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?int $language_id = null,
        public ?int $country_id = null,
        public ?bool $default = null,
        public ?bool $active = null,
        public ?array $translations = null,
    ) {}
}
