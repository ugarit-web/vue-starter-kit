<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Helpers;

use Carbon\Carbon;
use Heritage\Database\Eloquent\Builder;
use Heritage\Database\Eloquent\Model;
use Heritage\Http\Request;
use Heritage\Translation\Locales;
use RuntimeException;
use Throwable;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LocaleResource;

/**
 * Class LocaleHelper
 *
 * Locale utilities of the i18n artifact: code <-> locale_id conversion (delegated to the
 * kernel LocaleResolver, which this artifact binds to DatabaseLocaleResolver) and access to
 * Locale models (configured in config('i18n.models.locale')).
 */
class LocaleHelper
{
    /**
     * Get the locale ID for a code ("ar", "ar-SA"), or for the current application locale.
     *
     * @param  string|null  $code
     * @return int|null
     */
    public static function getLocaleId(?string $code = null): ?int
    {
        $id = Locales::resolver()->toStorage($code ?? app()->getLocale());

        return $id !== null ? (int) $id : null;
    }

    /**
     * Get the locale code (like "en" or "ar-SA") for a locale ID, or the current locale.
     *
     * @param  int|null  $id
     * @return string|null
     */
    public static function getLocaleCode(?int $id = null): ?string
    {
        return $id === null ? app()->getLocale() : Locales::resolver()->fromStorage($id);
    }

    /**
     * Resolve the active locale record for the current application locale.
     *
     * @param  bool  $withRelations
     * @return \Heritage\Database\Eloquent\Model|null
     */
    public static function getCurrentLocale(bool $withRelations = true): ?Model
    {
        $locale = self::getLocaleById(self::getLocaleId(), $withRelations);

        if ($locale !== null) {
            return $locale;
        }

        $query = self::localeQuery();

        if ($withRelations) {
            $query->with(['language', 'country']);
        }

        return (clone $query)->where('default', true)->first()
            ?? $query->first();
    }

    /**
     * Get the Locale model by its ID (cached).
     *
     * @param  int|null  $id
     * @param  bool  $withRelations
     * @return \Heritage\Database\Eloquent\Model|null
     */
    public static function getLocaleById(?int $id, bool $withRelations = true): ?Model
    {
        if ($id === null) {
            return null;
        }

        static $localeModels = [];

        if (! array_key_exists($id, $localeModels)) {
            $query = self::localeQuery();

            if ($withRelations) {
                $query->with(['language', 'country']);
            }

            $localeModels[$id] = $query->find($id);
        }

        return $localeModels[$id];
    }

    /**
     * Format a date based on the application's locale using Carbon only.
     *
     * @param  string  $date
     * @return string
     */
    public static function formatLocalizedDate(string $date): string
    {
        $carbonDate = Carbon::parse($date);

        $locale = app()->getLocale();
        $carbonDate->locale($locale);

        if ($locale === 'ar') {
            return $carbonDate->translatedFormat('F Y');
        }

        return $carbonDate->format('F, Y');
    }

    /**
     * The Eloquent query builder for locales (config('i18n.models.locale')).
     *
     * @return \Heritage\Database\Eloquent\Builder
     */
    protected static function localeQuery(): Builder
    {
        $model = config('i18n.models.locale');

        if (! is_string($model) || ! is_subclass_of($model, Model::class)) {
            throw new RuntimeException('config(\'i18n.models.locale\') must name an Eloquent model class.');
        }

        return $model::query();
    }

    /**
     * Resolve shared Inertia props for locales and active locale.
     *
     * Queries database models with relations when available, and gracefully falls back
     * to config-defined locales if the database is unmigrated or unavailable.
     *
     * @param  \Heritage\Http\Request|null  $request
     * @return array{locales: array<int, mixed>, locale: mixed}
     */
    public static function inertiaProps(?Request $request = null): array
    {
        $currentCode = app()->getLocale();

        try {
            $locales = self::localeQuery()->with(['language', 'country'])->get();

            if ($locales->isNotEmpty()) {
                $activeLocale = $locales->firstWhere('code', $currentCode) ?? $locales->first();

                return [
                    'locales' => LocaleResource::collection($locales)->resolve(),
                    'locale'  => $activeLocale ? LocaleResource::make($activeLocale)->resolve() : null,
                ];
            }
        } catch (Throwable) {
            // Graceful fallback when database tables are absent or offline
        }

        $configLocales = config('i18n.supported_locales')
            ?? config('locale.available_locales')
            ?? [];

        $fallbackList = [];

        foreach ($configLocales as $code => $meta) {
            $fallbackList[] = [
                'id'           => null,
                'code'         => $code,
                'name'         => $meta['name'] ?? $code,
                'native'       => $meta['native'] ?? $code,
                'direction'    => $meta['direction'] ?? 'ltr',
                'script'       => $meta['script'] ?? 'Latn',
                'regional'     => $meta['regional'] ?? $code,
                'flag'         => $meta['flag'] ?? '',
                'default'      => ($code === config('i18n.default_locale', 'ar')),
                'active'       => true,
                'language'     => [
                    'code'   => $code,
                    'name'   => $meta['name'] ?? $code,
                    'native' => $meta['native'] ?? $code,
                ],
                'country'      => null,
                'translations' => (object) [],
            ];
        }

        $activeFallback = collect($fallbackList)->firstWhere('code', $currentCode)
            ?? ($fallbackList[0] ?? null);

        return [
            'locales' => $fallbackList,
            'locale'  => $activeFallback,
        ];
    }
}
