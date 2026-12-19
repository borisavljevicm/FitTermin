<?php

namespace Database\Factories;

use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'training_session_id' => TrainingSession::factory(),
            'status' => fake()->randomElement(['active', 'cancelled', 'attended', 'no_show']),
            'cancelled_at' => fake()->dateTime(),
        ];
    }
}
