<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Database\Factories;

use Apps\Auth\Models\User;
use Heritage\Support\Facades\Hash;
use Heritage\Support\Str;
use Ugarit\Artifacts\Users\Database\Factories\UserFactory as BaseUserFactory;

/**
 * Class UserFactory
 *
 * Factory for generating authenticated starter-kit User instances with optional
 * Two-Factor Authentication and email verification states.
 *
 * @extends BaseUserFactory
 */
class UserFactory extends BaseUserFactory
{
    /**
     * The model that this factory corresponds to.
     *
     * @var class-string<\Apps\Auth\Models\User>
     */
    protected $model = User::class;

    /**
     * The current cached password hash being used by the factory.
     *
     * @var string|null
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            /* @chisel-2fa */
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            /* @end-chisel-2fa */
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the model has two-factor authentication configured.
     *
     * @return static
     */
    public function withTwoFactor(): static
    {
        /* @chisel-2fa */
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => encrypt('secret'),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
            'two_factor_confirmed_at' => now(),
        ]);
        /* @end-chisel-2fa */
    }
}
