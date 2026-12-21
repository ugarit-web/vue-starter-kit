<?php

declare(strict_types=1);

namespace Apps\Panel\Providers;

use Apps\Panel\Console\Commands\InstallFeaturesCommand;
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
     * Bootstrap panel surface services and register console commands.
     *
     * @return void
     */
    public function boot(): void
    {
        // Guard with class_exists because Chisel removes InstallFeaturesCommand once setup completes.
        if ($this->app->runningInConsole() && class_exists(InstallFeaturesCommand::class)) {
            $this->commands([
                InstallFeaturesCommand::class,
            ]);
        }
    }
}