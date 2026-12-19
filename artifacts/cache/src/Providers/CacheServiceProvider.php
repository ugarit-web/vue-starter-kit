<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Cache\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class CacheServiceProvider
 *
 * Service provider of the Cache artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (cache::file.key),
 * views (cache::view) and routes/web.php and routes/api.php.
 */
class CacheServiceProvider extends ServiceProvider
{
    /**
     * Register cache domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Cache service bindings
    }

    /**
     * Bootstrap cache domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Cache bootstrapping beyond the resources the kernel loads
    }
}
