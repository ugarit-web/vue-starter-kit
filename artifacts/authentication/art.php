<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication;

use Heritage\Support\Artifact;

/**
 * Artifact manifest for the Authentication domain artifact.
 *
 * Supplies starter-kit authentication persistence extensions (Two-Factor
 * Authentication columns on `users` and WebAuthn `passkeys` storage) on top
 * of the pure headless `users` artifact.
 */
return new class extends Artifact
{
    /**
     * The unique slug identifier for this artifact.
     *
     * @var string
     */
    public string $id = 'authentication';

    /**
     * The human-readable display name of this artifact.
     *
     * @var string
     */
    public string $name = 'Authentication Domain';

    /**
     * The semantic version of this artifact following Ugarit versioning (1.00.00).
     *
     * @var string
     */
    public string $version = '1.00.00';

    /**
     * Human-readable description of what this artifact provides.
     *
     * @var string
     */
    public string $description = 'Two-Factor Authentication (2FA) and WebAuthn Passkeys persistence extensions for Ugarit Starter Kits';

    /**
     * Technical capabilities exposed by this artifact to other artifacts.
     *
     * @var array<string, string>
     */
    public array $capabilities = [
        'two_factor' => 'Encrypted TOTP secret, recovery codes, and confirmation timestamps for user accounts',
        'passkeys' => 'WebAuthn passkey credentials and authenticator metadata storage',
    ];

    /**
     * Service providers that should be registered when this artifact is loaded.
     *
     * @var array<int, class-string<\Heritage\Support\ServiceProvider>>
     */
    public array $providers = [
        Providers\AuthenticationServiceProvider::class,
    ];

    /**
     * Capability slugs required from other artifacts before this one can boot.
     *
     * @var array<int, string>
     */
    public array $requires = [
        'users',
    ];

    /**
     * Perform any bootstrap logic specific to this artifact.
     *
     * @return void
     */
    public function boot(): void
    {
        // Internal authentication artifact bootstrap logic
    }
};
