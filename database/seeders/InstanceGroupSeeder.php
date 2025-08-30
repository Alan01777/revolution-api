<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Instance;
use App\Models\InstanceGroup;

class InstanceGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar grupos básicos sem dependência de evolution connections
        $groups = [
            ['name' => 'Grupo Principal', 'description' => 'Grupo principal de instâncias', 'status' => 'active'],
            ['name' => 'Grupo Teste', 'description' => 'Grupo para testes', 'status' => 'active'],
        ];

        foreach ($groups as $groupData) {
            InstanceGroup::create($groupData);
        }

        $this->command->info('Instance groups created successfully.');
    }
}
