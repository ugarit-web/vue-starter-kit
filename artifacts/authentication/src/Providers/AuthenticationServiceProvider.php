<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class AuthenticationServiceProvider
 *
 * Service provider for the Authentication artifact domain. Migrations are
 * loaded automatically by the kernel via ArtifactResourcesServiceProvider.
 */
class AuthenticationServiceProvider extends ServiceProvider
{
    /**
     * Register authentication artifact services.
     *
     * @return void
     */
    public function register(): void
    {
        // Authentication service bindings
    }

    /**
     * Bootstrap authentication artifact services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Authentication bootstrapping beyond convention-loaded resources
    }
}
