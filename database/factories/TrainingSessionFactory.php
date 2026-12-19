<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrainingSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'training_type_id' => TrainingType::factory(),
            'room_id' => Room::factory(),
            'trainer_id' => User::factory(),
            'starts_at' => fake()->dateTime(),
            'ends_at' => fake()->dateTime(),
            'capacity' => fake()->randomNumber(),
        ];
    }
}
