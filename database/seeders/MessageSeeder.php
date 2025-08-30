<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Instance;
use App\Models\Message;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instances = Instance::all();
        
        if ($instances->count() < 2) {
            $this->command->info('Skipping message seeding: Need at least 2 instances.');
            return;
        }
        
        // Para cada instância, criar algumas mensagens enviadas para outras instâncias
        foreach ($instances as $sender) {
            // Selecionar 1-3 instâncias aleatórias como receptores (excluindo o remetente)
            $receivers = $instances->where('id', '!=', $sender->id)
                                  ->random(min(3, $instances->count() - 1));
            
            foreach ($receivers as $receiver) {
                // Criar 1-5 mensagens entre cada par de instâncias
                $messageCount = rand(1, 5);
                
                Message::factory($messageCount)->create([
                    'sender_instance_id' => $sender->id,
                    'receiver_instance_id' => $receiver->id,
                ]);
                
                // Algumas respostas na outra direção (de receiver para sender)
                if (rand(0, 1) > 0) {
                    $responseCount = rand(1, 3);
                    Message::factory($responseCount)->create([
                        'sender_instance_id' => $receiver->id,
                        'receiver_instance_id' => $sender->id,
                    ]);
                }
            }
        }
    }
}
