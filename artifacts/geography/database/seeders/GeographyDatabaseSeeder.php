<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Geography\Database\Seeders;

use Heritage\Database\Seeder;

/**
 * Master database seeder for the Geography artifact domain.
 *
 * Seeds geographic entities in strict hierarchical order:
 * countries, governorates, cities, districts, and locations.
 */
class GeographyDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds for the geography domain.
     *
     * @return void
     */
    public function run(): void
    {
        // Execute hierarchical geographic seeders from parent to child entities
        $this->call([
            CountrySeeder::class,
            GovernorateSeeder::class,
            CitySeeder::class,
            DistrictSeeder::class,
            LocationSeeder::class,
        ]);
    }
}
