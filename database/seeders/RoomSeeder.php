<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['name' => 'Velika sala', 'capacity' => 30, 'description' => 'Prostrana sala za HIIT i funkcionalne treninge.'],
            ['name' => 'Joga studio', 'capacity' => 15, 'description' => 'Mirna sala sa prostirkama, za jogu i pilates.'],
            ['name' => 'Spinning sala', 'capacity' => 12, 'description' => 'Sala sa 12 sobnih bicikala.'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
