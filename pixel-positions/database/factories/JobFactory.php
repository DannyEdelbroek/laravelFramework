<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' => \App\Models\Employer::factory(),
            'title' => fake()->jobTitle(),
            'salary' => fake()->randomElement(['$50000', '$60000', '$70000', '$80000', '$90000', '$100000']),
            'location' => 'remote',
            'schedule' => fake()->randomElement(['full_time', 'part_time']),
            'url' => fake()->url(),
            'featured' => fake()->boolean(),
        ];
    }
}
