<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\OpenRouterConnection;
use App\Models\User;

class OpenRouterConnectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found, skipping OpenRouterConnectionSeeder.');
            return;
        }

        foreach ($users as $user) {
            OpenRouterConnection::factory()->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
