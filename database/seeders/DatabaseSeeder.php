<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Redosled je bitan zbog stranih ključeva.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RoomSeeder::class,
            TrainingTypeSeeder::class,
            TrainingSessionSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
