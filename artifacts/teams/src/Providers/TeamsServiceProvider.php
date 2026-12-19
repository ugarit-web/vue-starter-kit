<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Teams\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class TeamsServiceProvider
 *
 * Service provider of the Teams artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (teams::file.key),
 * views (teams::view) and routes/web.php and routes/api.php.
 */
class TeamsServiceProvider extends ServiceProvider
{
    /**
     * Register teams domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Teams service bindings
    }

    /**
     * Bootstrap teams domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Teams bootstrapping beyond the resources the kernel loads
    }
}
