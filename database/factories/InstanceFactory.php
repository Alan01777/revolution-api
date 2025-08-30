<?php

namespace Database\Factories;

use App\Models\EvolutionConnections;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Instance>
 */
class InstanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'api_connection_id' => EvolutionConnections::factory(),
            'name' => fake()->unique()->company(),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
