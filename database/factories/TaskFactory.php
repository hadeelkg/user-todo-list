<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Assign task to a random existing user
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),

            'title' => $this->faker->sentence(3),   // Random 3-word task title
            'is_completed' => $this->faker->boolean(30), // 30% chance completed
        ];
    }
}
