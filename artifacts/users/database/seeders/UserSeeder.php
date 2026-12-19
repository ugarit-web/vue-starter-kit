<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Database\Seeders;

use Heritage\Database\Seeder;
use Heritage\Support\Facades\Hash;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Database seeder for baseline User records in the Users artifact.
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds to ensure a default development user exists.
     *
     * @return void
     */
    public function run(): void
    {
        // Seed default development user idempotently
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );
    }
}
