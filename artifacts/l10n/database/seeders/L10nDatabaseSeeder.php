<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Master database seeder for the L10n artifact domain.
 */
class L10nDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            LocaleSeeder::class,
        ]);
    }
}
