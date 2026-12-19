<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Database\Seeders;

use Heritage\Database\Seeder;
use Heritage\Support\Facades\DB;

/**
 * Seeds the baseline languages of the application: Arabic and English.
 *
 * Their translated names require the locales table to exist, so LocaleSeeder
 * adds the multilingual translations after establishing base locales.
 */
class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $now = now();

        foreach ($this->records() as $record) {
            DB::table('languages')->updateOrInsert(
                ['code' => $record['code']],
                [
                    'native_name' => $record['native_name'],
                    'ltr' => $record['ltr'],
                    'active' => $record['active'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * The fixed baseline language records.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return [
            [
                'code' => 'ar',
                'native_name' => 'العربية',
                'ltr' => false,
                'active' => true,
            ],
            [
                'code' => 'en',
                'native_name' => 'English',
                'ltr' => true,
                'active' => true,
            ],
        ];
    }
}
