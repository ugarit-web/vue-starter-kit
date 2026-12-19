<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * The criteria of the Locale listing, read from the query string with fromQuery():
 * `search`, `sort` (`-column` descending), `page`, `per_page` and the filters below.
 */
class IndexLocaleParcel extends QueryParcel
{
    /**
     * Create a new Parcel instance; each parameter is a filter, applied when it is not null.
     *
     * @param  int|null  $language_id  Only the records with this language_id.
     * @param  int|null  $country_id  Only the records with this country_id.
     * @param  bool|null  $default  Only the records with this default.
     * @param  bool|null  $active  Only the records with this active.
     */
    public function __construct(
        public ?int $language_id = null,
        public ?int $country_id = null,
        public ?bool $default = null,
        public ?bool $active = null,
    ) {}

    /**
     * The columns the search term is matched against.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['name'];
    }

    /**
     * The columns the listing may be sorted by.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['name', 'created_at'];
    }
}
