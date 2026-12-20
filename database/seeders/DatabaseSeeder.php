<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Production content is managed through the Admin interface.
     * Sample content is available only through DemoContentSeeder in non-production environments.
     */
    public function run(): void
    {
        // Intentionally empty: never insert demo content into a production database.
    }
}
