<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Master database seeder for the i18n artifact.
 */
class I18nDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
        ]);
    }
}
