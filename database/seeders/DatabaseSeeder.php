<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Admin accounts are not seeded on purpose: create one with `php artisan admin:create`.
     */
    public function run(): void
    {
        $this->call(DemoContentSeeder::class);
    }
}
