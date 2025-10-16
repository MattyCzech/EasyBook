<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Služba ' . $this->faker->randomNumber(2),
            'description' => 'Popis služby ' . $this->faker->randomNumber(2),
            'price' => $this->faker->numberBetween(500, 5000),
            'is_active' => true,
        ];
    }
}
