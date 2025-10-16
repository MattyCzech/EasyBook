<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_id' => \App\Models\Service::factory(),
            'date' => $this->faker->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'hour' => $this->faker->numberBetween(9, 17),
            'client_name' => $this->faker->name(),
            'client_email' => $this->faker->safeEmail(),
            'total_price' => $this->faker->numberBetween(500, 5000),
            'status' => 'pending',
        ];
    }
}
