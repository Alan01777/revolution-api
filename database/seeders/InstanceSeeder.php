<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EvolutionConnections;
use App\Models\Instance;
use App\Models\User;

class InstanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar instâncias básicas sem dependência de evolution connections
        $instances = [
            [
                'name' => 'Alan',
                'phone' => '5599984503077',
                'status' => 'active',
                'temperature' => 'cold',
                'timezone' => 'America/Sao_Paulo',
                'initial_schedule' => '09:00:00',
                'final_schedule' => '21:00:00',
                'allowed_days' => 127,
                'min_interval_seconds' => 3600,
                'max_messages_per_day' => 1000,
                'jitter_seconds' => 300,
                'daily_sent_count' => 0,
                'response_cooldown_minutes' => 15,
            ],
            [
                'name' => 'SonnIA',
                'phone' => '5599984503078',
                'status' => 'active',
                'temperature' => 'cold',
                'timezone' => 'America/Sao_Paulo',
                'initial_schedule' => '09:00:00',
                'final_schedule' => '21:00:00',
                'allowed_days' => 127,
                'min_interval_seconds' => 3600,
                'max_messages_per_day' => 1000,
                'jitter_seconds' => 300,
                'daily_sent_count' => 0,
                'response_cooldown_minutes' => 15,
            ],
        ];

        foreach ($instances as $instanceData) {
            Instance::create($instanceData);
        }

        // Associar instâncias aos grupos
        $group = \App\Models\InstanceGroup::first();
        if ($group) {
            $instanceIds = Instance::pluck('id')->toArray();
            $group->instances()->attach($instanceIds);
        }

        $this->command->info('Instances created and attached to groups successfully.');
    }
}
