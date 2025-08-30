<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EvolutionConnections>
 */
class EvolutionConnectionsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->company() . ' Connection',
            'description' => fake()->sentence(),
            'endpoint' => fake()->url(),
            'api_key' => fake()->uuid(),
        ];
    }
}
