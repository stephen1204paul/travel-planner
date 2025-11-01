<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user with trips, destinations, and expenses
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 3 trips for the test user
        $user->trips()->createMany(
            \App\Models\Trip::factory(3)->make()->toArray()
        );

        // Add destinations and expenses to each trip
        foreach ($user->trips as $trip) {
            // Add 2-4 destinations per trip
            $destinationCount = rand(2, 4);
            for ($i = 0; $i < $destinationCount; $i++) {
                $trip->destinations()->create(
                    \App\Models\Destination::factory()->make(['order' => $i])->toArray()
                );
            }

            // Add 5-15 expenses per trip
            $expenseCount = rand(5, 15);
            $trip->expenses()->createMany(
                \App\Models\Expense::factory($expenseCount)->make()->toArray()
            );
        }

        // Create additional random users with trips
        User::factory(2)->create()->each(function ($user) {
            $user->trips()->createMany(
                \App\Models\Trip::factory(rand(1, 3))->make()->toArray()
            );

            foreach ($user->trips as $trip) {
                $trip->destinations()->createMany(
                    \App\Models\Destination::factory(rand(2, 4))->make()->toArray()
                );
                $trip->expenses()->createMany(
                    \App\Models\Expense::factory(rand(5, 15))->make()->toArray()
                );
            }
        });
    }
}
