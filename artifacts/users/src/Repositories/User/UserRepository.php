<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Repositories\User;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Persistence layer for User records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods
 * to customize how browse() applies query filters.
 *
 * @extends ModelRepository<User>
 */
class UserRepository extends ModelRepository implements UserRepositoryInterface
{
    /**
     * Create a new UserRepository instance.
     *
     * @param  User  $model  Underlying User Eloquent model instance.
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Determine if a user exists with the given email address.
     *
     * @param  string  $email  The email address to check.
     * @return bool
     */
    public function existsByEmail(string $email): bool
    {
        return $this->model->newQuery()->where('email', $email)->exists();
    }

    /**
     * Find a user by their email address.
     *
     * @param  string  $email  The email address to search for.
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->newQuery()->where('email', $email)->first();
    }
}
