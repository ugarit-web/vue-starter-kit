<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Parcels\User\Capabilities;

use Heritage\Parcels\QueryParcel;

/**
 * Query criteria for listing User records, parsed from the request query string
 * via fromQuery(): `search`, `sort` (`-column` descending), `page`, `per_page`,
 * and explicit field filters.
 */
class IndexUserParcel extends QueryParcel
{
    /**
     * Create a new IndexUserParcel instance; non-null parameters act as filters.
     *
     * @param  string|null  $email  Filter records matching this email address.
     */
    public function __construct(
        public ?string $email = null,
    ) {}

    /**
     * Columns matched against the free-text search term.
     *
     * @return array<int, string>
     */
    public function searchable(): array
    {
        return ['name', 'email'];
    }

    /**
     * Columns permitted for sorting the user listing.
     *
     * @return array<int, string>
     */
    public function sortable(): array
    {
        return ['name', 'email', 'created_at'];
    }
}
