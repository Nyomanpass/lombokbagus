<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name), 'slug' => Str::slug($name), 'category' => 'Snorkeling',
            'description' => fake()->sentence(), 'duration' => '4 jam', 'price' => 500000,
            'pricing_type' => 'per_person', 'minimum_guests' => 1, 'maximum_guests' => 20,
            'daily_capacity' => 20, 'features' => ['Peralatan'], 'is_active' => true,
        ];
    }
}
