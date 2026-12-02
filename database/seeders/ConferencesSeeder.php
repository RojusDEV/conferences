<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 5; $i++) {
            Conference::create([
                'title' => fake()->sentence(4),
                'description' => fake()->paragraph(3),
                'date' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
                'address' => fake()->streetAddress() . ', ' . fake()->city(),
                'participants_count' => fake()->numberBetween(20, 500),
            ]);
        }
    }
}
