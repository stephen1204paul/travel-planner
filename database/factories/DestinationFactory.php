<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $arrivalDate = fake()->dateTimeBetween('now', '+6 months');
        $departureDate = fake()->dateTimeBetween($arrivalDate, $arrivalDate->format('Y-m-d').' +5 days');

        return [
            'trip_id' => \App\Models\Trip::factory(),
            'location' => fake()->city() . ', ' . fake()->country(),
            'arrival_date' => $arrivalDate,
            'departure_date' => $departureDate,
            'notes' => fake()->optional()->sentence(),
            'order' => 0,
        ];
    }
}
