<?php

declare(strict_types=1);

namespace Apps\Auth\Models;

use Heritage\Database\Eloquent\Attributes\Fillable;
use Heritage\Database\Eloquent\Attributes\Hidden;
use Heritage\Notifications\Notifiable;
use Heritage\Support\Carbon;
use Ugarit\Artifacts\Authentication\Database\Factories\UserFactory;
use Ugarit\Artifacts\Teams\Concerns\HasTeams;
use Ugarit\Artifacts\Users\Models\User as BaseUser;
use Ugarit\Fortify\Contracts\PasskeyUser;
use Ugarit\Fortify\PasskeyAuthenticatable;
use Ugarit\Fortify\TwoFactorAuthenticatable;

/**
 * Class User
 *
 * Starter-kit authentication user model extending the pure headless core
 * `Ugarit\Artifacts\Users\Models\User` model with Fortify Two-Factor
 * Authentication, WebAuthn Passkeys, and modular Teams membership support.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property int|null $current_team_id
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'current_team_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends BaseUser implements PasskeyUser
{
    use HasTeams, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Bind the model explicitly to the `users` table owned by `artifacts/users`.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Create a new factory instance for the authentication user model.
     *
     * @return \Ugarit\Artifacts\Authentication\Database\Factories\UserFactory
     */
    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            /* @chisel-2fa */
            'two_factor_confirmed_at' => 'datetime',
            /* @end-chisel-2fa */
        ];
    }
}
