<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TrainingTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => 'Trening '.fake()->unique()->numberBetween(1, 100000),
            'description' => fake()->sentence(),
        ];
    }
}
