<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CinemaLocationSeeder::class,
            FilmSeeder::class,
            SalleSeeder::class,
            SiegeSeeder::class,
            GenerateWeeklyShowtimesSeeder::class,
        ]);
    }
}
