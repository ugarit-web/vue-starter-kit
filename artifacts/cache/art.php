<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Cache;

use Heritage\Support\Artifact;

/**
 * Artifact manifest for the Cache domain artifact.
 *
 * This file defines the identity, capabilities, providers, and dependencies
 * for the cache artifact within the Ugarit ecosystem.
 */
return new class extends Artifact
{
    /**
     * The unique slug identifier for this artifact.
     *
     * @var string
     */
    public string $id = 'cache';

    /**
     * The human-readable display name of this artifact.
     *
     * @var string
     */
    public string $name = 'Cache Domain';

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
    public string $description = 'Database cache store and distributed atomic locks';

    /**
     * Technical capabilities exposed by this artifact to other artifacts.
     *
     * Keys are capability slugs, values describe what the capability provides.
     *
     * @var array<string, string>
     */
    public array $capabilities = [
        'store' => 'Database-backed key-value cache storage with expiration indexing',
        'locks' => 'Distributed atomic locks for concurrency-safe critical sections',
    ];

    /**
     * Service providers that should be registered when this artifact is loaded.
     *
     * @var array<int, class-string<\Heritage\Support\ServiceProvider>>
     */
    public array $providers = [
        Providers\CacheServiceProvider::class,
    ];

    /**
     * Capability slugs required from other artifacts before this one can boot.
     *
     * @var array<int, string>
     */
    public array $requires = [
        //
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
        // Internal cache artifact bootstrap logic
    }
};
