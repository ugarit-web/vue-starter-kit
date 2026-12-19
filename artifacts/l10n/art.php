<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n;

use Heritage\Support\Artifact;

/**
 * Artifact manifest for the L10n domain artifact.
 *
 * This file defines the identity, capabilities, providers, and dependencies
 * for the l10n artifact within the Ugarit ecosystem.
 */
return new class extends Artifact
{
    /**
     * The unique slug identifier for this artifact.
     *
     * @var string
     */
    public string $id = 'l10n';

    /**
     * The human-readable display name of this artifact.
     *
     * @var string
     */
    public string $name = 'Localization Domain';

    /**
     * The semantic version of this artifact following Ugarit versioning (1.00.00).
     *
     * @var string
     */
    public string $version = '1.00.00';

    /**
     * Human-readable description of what this artifact provides.
     *
     * @var string
     */
    public string $description = 'Regional localization, locale resolution, language file management, and regional formatting overrides';

    /**
     * Technical capabilities exposed by this artifact to other artifacts.
     *
     * Keys are capability slugs, values describe what the capability provides.
     *
     * @var array<string, string>
     */
    public array $capabilities = [
        'locales'        => 'Locale management, fallback hierarchy, and directional resolution (RTL/LTR)',
        'language_files' => 'Application language file overrides and translation key editing',
        'resolver'       => 'Database-driven locale resolution for entity multilingual storage',
    ];

    /**
     * Service providers that should be registered when this artifact is loaded.
     *
     * @var array<int, class-string<\Heritage\Support\ServiceProvider>>
     */
    public array $providers = [
        Providers\L10nServiceProvider::class,
    ];

    /**
     * Capability slugs required from other artifacts before this one can boot.
     *
     * @var array<int, string>
     */
    public array $requires = [
        'i18n.languages',
    ];

    /**
     * Perform any bootstrap logic specific to this artifact.
     *
     * Called after all providers have been registered and booted.
     *
     * @return void
     */
    public function boot(): void
    {
        // Internal l10n artifact bootstrap logic
    }
};
