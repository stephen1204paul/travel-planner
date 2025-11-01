<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['flights', 'accommodation', 'food', 'activities', 'transportation', 'shopping', 'other'];
        $category = fake()->randomElement($categories);

        $descriptions = [
            'flights' => ['Round trip flight', 'One-way ticket', 'Flight booking'],
            'accommodation' => ['Hotel stay', 'Airbnb booking', 'Hostel reservation'],
            'food' => ['Restaurant dinner', 'Breakfast', 'Lunch', 'Snacks', 'Groceries'],
            'activities' => ['Museum ticket', 'Tour booking', 'Activity pass', 'Entertainment'],
            'transportation' => ['Taxi fare', 'Bus ticket', 'Train ride', 'Car rental'],
            'shopping' => ['Souvenirs', 'Clothing', 'Local crafts'],
            'other' => ['Miscellaneous expense', 'Other'],
        ];

        return [
            'trip_id' => \App\Models\Trip::factory(),
            'category' => $category,
            'description' => fake()->randomElement($descriptions[$category]),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'currency' => fake()->randomElement(['USD', 'EUR', 'GBP', 'JPY']),
            'date' => fake()->dateTimeBetween('now', '+6 months'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
