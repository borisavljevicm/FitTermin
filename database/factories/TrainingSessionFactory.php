<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrainingSessionFactory extends Factory
{
    /**
     * Podrazumevano: termin sutra, traje 1 h, kapacitet 10.
     */
    public function definition(): array
    {
        $startsAt = now()->addDay()->setTime(18, 0);

        return [
            'training_type_id' => TrainingType::factory(),
            'room_id' => Room::factory()->state(['capacity' => 30]),
            'trainer_id' => User::factory()->trainer(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'capacity' => 10,
        ];
    }

    /**
     * Termin koji počinje za zadati broj minuta od sada (negativno = u prošlosti).
     */
    public function startingInMinutes(int $minutes): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => now()->addMinutes($minutes),
            'ends_at' => now()->addMinutes($minutes + 60),
        ]);
    }
}
