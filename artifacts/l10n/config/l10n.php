<?php

declare(strict_types=1);

/**
 * Ugarit Localization (l10n) Artifact Configuration
 *
 * This configuration file serves as the canonical manifest and operational
 * configuration for the Ugarit Localization (l10n) artifact. It defines
 * architectural metadata, locale models, database table bindings, locale
 * resolution rules, regional formatting, language file overrides, and routing.
 */
return [
    /**
     * --------------------------------------------------------------------------
     * Artifact Manifest & Architectural Metadata
     * --------------------------------------------------------------------------
     */
    'manifest' => [
        'name'        => 'Ugarit Localization (l10n) Artifact',
        'slug'        => 'l10n',
        'version'     => '1.00.00',
        'description' => 'Regional localization, locale resolution, language file overrides, and user locale preference settings.',
        'author'      => 'Muath R Abu Ouda <muathrabuouda@hotmail.com>',
        'license'     => 'MIT',
        'provider'    => \Ugarit\Artifacts\L10n\Providers\L10nServiceProvider::class,
        'tags'        => [
            'l10n',
            'localization',
            'locales',
            'overrides',
            'resolver',
        ],
    ],

    /**
     * --------------------------------------------------------------------------
     * Domain Models Registry
     * --------------------------------------------------------------------------
     */
    'models' => [
        'locale'  => \Ugarit\Artifacts\L10n\Models\Locale::class,
        'country' => \Ugarit\Artifacts\Geography\Models\Country::class,
    ],

    /**
     * --------------------------------------------------------------------------
     * Database Table Names
     * --------------------------------------------------------------------------
     */
    'tables' => [
        'locales' => env('UGARIT_L10N_LOCALES_TABLE', 'locales'),
    ],

    /**
     * --------------------------------------------------------------------------
     * Application & Default Locale Resolution
     * --------------------------------------------------------------------------
     */
    'locale'          => env('APP_LOCALE', env('UGARIT_LOCALE', 'ar')),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', env('UGARIT_FALLBACK_LOCALE', 'en')),
    'faker_locale'    => env('APP_FAKER_LOCALE', 'ar_SA'),
    'default_locale'  => env('APP_DEFAULT_LOCALE', env('APP_LOCALE', 'ar')),

    /**
     * The resolver class used by translatable models to resolve locale IDs.
     */
    'resolver' => \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver::class,

    /**
     * Translation storage strategy ('id' stores locale_id, 'code' stores locale code).
     */
    'storage' => env('APP_LOCALE_STORAGE', 'id'),

    /**
     * --------------------------------------------------------------------------
     * Regional Defaults
     * --------------------------------------------------------------------------
     */
    'defaults' => [
        'locale'          => env('APP_LOCALE', env('UGARIT_LOCALE', 'ar')),
        'fallback_locale' => env('APP_FALLBACK_LOCALE', env('UGARIT_FALLBACK_LOCALE', 'en')),
        'faker_locale'    => env('APP_FAKER_LOCALE', 'ar_SA'),
        'direction'       => 'rtl',
        'script'          => 'Arab',
    ],

    /**
     * --------------------------------------------------------------------------
     * Feature Toggles & Capabilities
     * --------------------------------------------------------------------------
     */
    'features' => [
        'cascade_fallback'           => env('UGARIT_L10N_CASCADE_FALLBACK', true),
        'auto_detect_browser_locale' => env('UGARIT_L10N_AUTO_DETECT', true),
        'overrides_enabled'          => env('UGARIT_L10N_OVERRIDES_ENABLED', true),
    ],

    /**
     * --------------------------------------------------------------------------
     * Database Seeders Registry
     * --------------------------------------------------------------------------
     */
    'seeders' => [
        'tables' => [
            'locales' => \Ugarit\Artifacts\L10n\Database\Seeders\LocaleSeeder::class,
        ],
    ],
];
