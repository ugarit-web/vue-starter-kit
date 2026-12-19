<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Database\Seeders;

use Heritage\Database\Seeder;
use Heritage\Support\Facades\DB;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Seeds base locale records for each active language, setting Arabic as default,
 * and synchronizing initial translated names.
 */
class LocaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Flush stale resolver memory and cache before and after seeding
        \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver::flush();

        $now = now();

        // 1. Establish base locale records directly to avoid translation resolution chicken-and-egg
        foreach ($this->records() as $record) {
            DB::table('locales')->updateOrInsert(
                [
                    'language_id' => $record['language_id'],
                    'country_id'  => $record['country_id'],
                ],
                [
                    'default'    => $record['default'],
                    'active'     => $record['active'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Flush resolver so the newly seeded records can be used immediately
        \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver::flush();

        // 2. Populate translated names for languages and locales now that locale storage records exist
        foreach ($this->languageNames() as $code => $name) {
            Language::query()->where('code', $code)->first()?->update(['name' => $name]);
            Locale::query()->whereHas('language', fn ($query) => $query->where('code', $code))->whereNull('country_id')->first()?->update(['name' => $name]);
        }

        // Final flush to ensure translated labels and locales are consistent
        \Ugarit\Artifacts\L10n\Localization\DatabaseLocaleResolver::flush();
    }

    /**
     * The names of the seeded languages, and of their locales, per locale.
     *
     * @return array<string, array<string, string>>
     */
    protected function languageNames(): array
    {
        return [
            'ar' => ['ar' => 'العربية', 'en' => 'Arabic'],
            'en' => ['ar' => 'الإنجليزية', 'en' => 'English'],
        ];
    }

    /**
     * The fixed records created by the seeder.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return Language::query()->orderBy('id')->get()->map(fn (Language $language) => [
            'language_id' => $language->id,
            'country_id'  => null,
            'default'     => $language->code === 'ar',
            'active'      => true,
        ])->all();
    }
}
