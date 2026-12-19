<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Localization;

use Heritage\Contracts\Translation\LocaleResolver;
use Heritage\Database\Eloquent\Model;
use Heritage\Support\Facades\Cache;
use Throwable;

/**
 * Locale resolver backed by the i18n artifact's locales table.
 *
 * Translation tables store a locale_id; codes are "language" or "language-COUNTRY"
 * (the same format as the Locale model's "code" attribute). Only active locales are
 * accepted for input, while every stored locale can still be read back.
 *
 * Locales are read with plain queries: Locale and Language are translatable themselves,
 * so loading them through Eloquent would ask this resolver for their own translations.
 */
class DatabaseLocaleResolver implements LocaleResolver
{
    /**
     * Cache key of the code → locale map. Forgotten when a language or locale is saved or deleted.
     */
    public const CACHE_KEY = 'i18n.resolver.locales';

    /**
     * Loaded locales keyed by code: ['id' => int, 'active' => bool, 'default' => bool, 'label' => string].
     *
     * @var array<string, array{id: int, active: bool, default: bool, label: string}>|null
     */
    protected ?array $locales = null;

    /**
     * Drop the cached map so the next read sees a panel change.
     */
    public static function flush(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (Throwable) {
            // The cache store is optional. The in-memory map below is still cleared.
        }

        if (! app()->bound(LocaleResolver::class)) {
            return;
        }

        $resolver = app(LocaleResolver::class);

        if ($resolver instanceof self) {
            $resolver->locales = null;
        }
    }

    public function current(): string
    {
        return (string) app()->getLocale();
    }

    public function default(): string
    {
        foreach ($this->locales() as $code => $locale) {
            if ($locale['default'] && $locale['active']) {
                return $code;
            }
        }

        return (string) config('locale.default_locale', config('app.locale', 'en'));
    }

    public function fallback(): string
    {
        return (string) config('locale.fallback_locale', config('app.fallback_locale', 'en'));
    }

    public function available(): array
    {
        return array_keys(array_filter($this->locales(), fn (array $locale) => $locale['active']));
    }

    public function isAvailable(string $code): bool
    {
        return ($this->find($code)['active'] ?? false) === true;
    }

    public function storageColumn(): string
    {
        return 'locale_id';
    }

    public function storageTable(): ?string
    {
        return (new (config('i18n.models.locale')))->getTable();
    }

    public function toStorage(string $code): string|int|null
    {
        return $this->find($code)['id'] ?? null;
    }

    public function fromStorage(string|int $value): ?string
    {
        foreach ($this->locales() as $code => $locale) {
            if ($locale['id'] === (int) $value) {
                return $code;
            }
        }

        return null;
    }

    public function label(string $code): string
    {
        return $this->find($code)['label'] ?? strtoupper($code);
    }

    /**
     * Find a locale by code, reloading once when it is missing (e.g. created after the first load).
     *
     * @return array{id: int, active: bool, default: bool, label: string}|null
     */
    protected function find(string $code): ?array
    {
        return $this->locales()[$code] ?? $this->locales(refresh: true)[$code] ?? null;
    }

    /**
     * Load locales with their language (and optional country) codes.
     *
     * @return array<string, array{id: int, active: bool, default: bool, label: string}>
     */
    protected function locales(bool $refresh = false): array
    {
        if ($this->locales !== null && ! $refresh) {
            return $this->locales;
        }

        if (! $refresh) {
            try {
                $cached = Cache::get(self::CACHE_KEY);

                if (is_array($cached)) {
                    return $this->locales = $cached;
                }
            } catch (Throwable) {
                // Read the database when the cache store is not available.
            }
        }

        $this->locales = $this->loadLocales();

        try {
            Cache::put(self::CACHE_KEY, $this->locales, 86400);
        } catch (Throwable) {
            //
        }

        return $this->locales;
    }

    /**
     * Load locales with their language (and optional country) codes.
     *
     * @return array<string, array{id: int, active: bool, default: bool, label: string}>
     */
    protected function loadLocales(): array
    {
        /** @var Model $locale */
        $locale = new (config('i18n.models.locale'));
        $languages = $locale->language()->getRelated()->getTable();
        $countries = $locale->country()->getRelated()->getTable();
        $table = $locale->getTable();

        $rows = $locale->getConnection()->table($table)
            ->join($languages, "{$languages}.id", '=', "{$table}.language_id")
            ->leftJoin($countries, "{$countries}.id", '=', "{$table}.country_id")
            ->when($locale->getConnection()->getSchemaBuilder()->hasColumn($table, 'deleted_at'),
                fn ($query) => $query->whereNull("{$table}.deleted_at"))
            ->get([
                "{$table}.id", "{$table}.active", "{$table}.default",
                "{$languages}.code as language_code", "{$languages}.native_name",
                "{$countries}.code as country_code",
            ]);

        $loaded = [];

        foreach ($rows as $row) {
            $code = $row->country_code ? "{$row->language_code}-{$row->country_code}" : $row->language_code;

            $loaded[$code] = [
                'id' => (int) $row->id,
                'active' => (bool) $row->active,
                'default' => (bool) $row->default,
                'label' => (string) ($row->native_name ?: strtoupper($code)),
            ];
        }

        return $loaded;
    }
}
