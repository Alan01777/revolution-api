<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\EvolutionConnections;
use App\Models\User;

class EvolutionConnectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found, skipping EvolutionConnectionsSeeder.');
            return;
        }

        foreach ($users as $user) {
            EvolutionConnections::factory()
                ->hasInstances(3) // For each connection, create 3 instances
                ->count(2)
                ->create([
                    'user_id' => $user->id,
                ]);
        }
    }
}
