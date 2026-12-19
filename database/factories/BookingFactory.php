<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    /**
     * Podrazumevano: aktivna rezervacija člana.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'training_session_id' => TrainingSession::factory(),
            'status' => Booking::STATUS_ACTIVE,
            'cancelled_at' => null,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);
    }
}
