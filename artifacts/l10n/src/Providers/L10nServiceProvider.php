<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Providers;

use Heritage\Contracts\Translation\LocaleResolver;
use Heritage\Support\Facades\DB;
use Heritage\Support\Facades\Schema;
use Heritage\Support\ServiceProvider;
use Throwable;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Class L10nServiceProvider
 *
 * Service provider of the L10n artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (l10n::file.key),
 * views (l10n::view) and routes/web.php and routes/api.php.
 */
class L10nServiceProvider extends ServiceProvider
{
    /**
     * Register l10n domain services into the IoC container.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/l10n.php', 'l10n');

        $this->app->singleton(LocaleResolver::class, DatabaseLocaleResolver::class);
    }

    /**
     * Bootstrap l10n domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerLanguageFileOverrides();

        // Avoid opening a database connection and executing schema/join queries on every
        // CLI command or test case boot; HTTP requests continue syncing the active locale.
        if (! $this->app->runningInConsole()) {
            $this->syncDefaultLocale();
        }

        // Flush resolver cache on Locale or Language changes
        foreach ([Locale::class, Language::class] as $model) {
            if (class_exists($model)) {
                $model::saved(fn () => DatabaseLocaleResolver::flush());
                $model::deleted(fn () => DatabaseLocaleResolver::flush());
                $model::restored(fn () => DatabaseLocaleResolver::flush());
            }
        }
    }

    /**
     * Panel edits of an application language file are read from lang/overrides after the packaged file.
     *
     * @return void
     */
    protected function registerLanguageFileOverrides(): void
    {
        $this->app->resolving('translator', function ($translator): void {
            $loader = $translator->getLoader();

            if (! method_exists($loader, 'addPath')) {
                return;
            }

            $path = lang_path('overrides');
            $paths = method_exists($loader, 'paths') ? $loader->paths() : [];

            if (! in_array($path, $paths, true)) {
                $loader->addPath($path);
            }
        });
    }

    /**
     * The panel's default locale wins over the value compiled into config/locale.php.
     * CLI and queue processes boot the application, so they see the database value.
     *
     * @return void
     */
    protected function syncDefaultLocale(): void
    {
        try {
            if (! Schema::hasTable('locales') || ! Schema::hasTable('languages')) {
                return;
            }

            $countries = Schema::hasTable('countries');
            $query = DB::table('locales')
                ->join('languages', 'languages.id', '=', 'locales.language_id')
                ->where('locales.default', true)
                ->where('locales.active', true)
                ->whereNull('locales.deleted_at');

            if ($countries) {
                $query->leftJoin('countries', 'countries.id', '=', 'locales.country_id');
            }

            $row = $query->first(array_filter([
                'languages.code as language_code',
                $countries ? 'countries.code as country_code' : null,
            ]));
        } catch (Throwable) {
            return;
        }

        if ($row === null || ! is_string($row->language_code) || $row->language_code === '') {
            return;
        }

        $country = $countries && isset($row->country_code) && is_string($row->country_code) && $row->country_code !== ''
            ? $row->country_code
            : null;

        $defaultLocale = $country ? "{$row->language_code}-{$country}" : $row->language_code;

        config([
            'l10n.default_locale'   => $defaultLocale,
            'locale.default_locale' => $defaultLocale,
            'i18n.default_locale'   => $defaultLocale,
        ]);
    }
}
