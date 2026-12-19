<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Contracts\Repositories\User;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Repository contract for User persistence, injected into capabilities and bound
 * to UserRepository by convention.
 *
 * @extends ModelRepositoryInterface<User>
 */
interface UserRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Determine if a user exists with the given email address.
     *
     * @param  string  $email  The email address to check.
     * @return bool
     */
    public function existsByEmail(string $email): bool;

    /**
     * Find a user by their email address.
     *
     * @param  string  $email  The email address to search for.
     * @return User|null
     */
    public function findByEmail(string $email): ?User;
}
