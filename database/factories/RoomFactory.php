<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => 'Sala '.fake()->unique()->numberBetween(1, 100000),
            'capacity' => fake()->numberBetween(10, 30),
            'description' => fake()->sentence(),
        ];
    }
}
