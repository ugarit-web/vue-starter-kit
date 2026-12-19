<?php

declare(strict_types=1);

namespace Apps\Web\Providers;

use Carbon\CarbonImmutable;
use Heritage\Support\Facades\Date;
use Heritage\Support\Facades\DB;
use Heritage\Support\ServiceProvider;
use Heritage\Validation\Rules\Password;

/**
 * Class WebAppServiceProvider
 *
 * Service provider for the public web delivery surface (`apps/web`).
 * Configures global application defaults such as immutable dates,
 * destructive database command protection, and production password policies.
 */
class WebAppServiceProvider extends ServiceProvider
{
    /**
     * Register any web surface services.
     *
     * @return void
     */
    public function register(): void
    {
        // Web surface bindings
    }

    /**
     * Bootstrap any web surface services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready Ugarit applications.
     *
     * @return void
     */
    protected function configureDefaults(): void
    {
        // Always use immutable Carbon date instances across domain boundaries.
        Date::use(CarbonImmutable::class);

        // Protect production databases against accidental destructive CLI commands.
        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        // Enforce strong password complexity rules in production environments.
        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
