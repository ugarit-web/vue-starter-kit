<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Parcels\User\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * Immutable data transfer parcel containing User attributes to create or update.
 *
 * When constructed via fromArray()/fromRequest(), the parcel tracks explicitly
 * provided keys so toAttributes() updates only submitted fields without clearing
 * omitted columns.
 */
class SaveUserParcel extends Parcel
{
    /**
     * Create a new SaveUserParcel instance.
     *
     * @param  int|null  $id  The record identifier when updating an existing user.
     * @param  string|null  $name  The user's display name.
     * @param  string|null  $email  The user's unique email address.
     * @param  string|null  $password  The plain-text password (hashed via model cast).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $password = null,
    ) {}
}
