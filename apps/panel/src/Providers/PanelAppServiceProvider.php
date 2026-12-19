<?php

declare(strict_types=1);

namespace Apps\Panel\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class PanelAppServiceProvider
 *
 * Service provider for the administrative panel and settings delivery surface (`apps/panel`).
 */
class PanelAppServiceProvider extends ServiceProvider
{
    /**
     * Register any panel surface services.
     *
     * @return void
     */
    public function register(): void
    {
        // Panel surface bindings
    }

    /**
     * Bootstrap any panel surface services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Panel surface bootstrapping
    }
}
