<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Queues\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class QueuesServiceProvider
 *
 * Service provider of the Queues artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (queues::file.key),
 * views (queues::view) and routes/web.php and routes/api.php.
 */
class QueuesServiceProvider extends ServiceProvider
{
    /**
     * Register queues domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Queues service bindings
    }

    /**
     * Bootstrap queues domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Queues bootstrapping beyond the resources the kernel loads
    }
}
