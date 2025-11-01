<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+6 months');
        $endDate = fake()->dateTimeBetween($startDate, $startDate->format('Y-m-d').' +2 weeks');

        return [
            'user_id' => \App\Models\User::factory(),
            'title' => fake()->randomElement([
                'Trip to ' . fake()->city(),
                fake()->country() . ' Adventure',
                'Exploring ' . fake()->city(),
                fake()->city() . ' Vacation',
            ]),
            'description' => fake()->optional()->paragraph(),
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }
}
