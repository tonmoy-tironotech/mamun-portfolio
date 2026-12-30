<?php

namespace Database\Factories;

use App\Models\TeamPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamPhoto>
 */
class TeamPhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'caption' => fake()->sentence(3),
            'year' => fake()->numberBetween(2010, 2026),
            'image' => '/uploads/team/'.fake()->uuid().'.jpg',
        ];
    }
}
