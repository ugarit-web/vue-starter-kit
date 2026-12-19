<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class I18nServiceProvider
 *
 * Service provider of the Internationalization (i18n) artifact domain.
 * Governs languages catalog, linguistic ISO dictionaries, and entity translatable bindings.
 */
class I18nServiceProvider extends ServiceProvider
{
    /**
     * Register i18n domain services into the IoC container.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/i18n.php', 'i18n');
    }

    /**
     * Bootstrap i18n domain services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Internationalization linguistic services bootstrap
    }
}
