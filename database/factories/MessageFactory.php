<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Gera um timestamp aleatório nos últimos 30 dias
        $sentAt = fake()->dateTimeBetween('-30 days', 'now');
        
        // Chance de 80% de ser entregue
        $deliveredAt = random_int(1, 100) <= 80 ? 
            fake()->dateTimeBetween($sentAt, '+2 minutes') : null;
        
        // Chance de 60% de ser lido (se entregue)
        $readAt = $deliveredAt && random_int(1, 100) <= 60 ? 
            fake()->dateTimeBetween($deliveredAt, '+30 minutes') : null;
            
        // Status com base nos timestamps
        $status = !$sentAt ? 'queued' : 
                 (!$deliveredAt ? 'sent' : 
                 (!$readAt ? 'delivered' : 'read'));
                 
        $messageTypes = ['text', 'media', 'template', 'interactive'];
        
        return [
            'sender_instance_id' => \App\Models\Instance::factory(),
            'receiver_instance_id' => \App\Models\Instance::factory(),
            'content' => fake()->realText(150),
            'message_type' => fake()->randomElement($messageTypes),
            'status' => $status,
            'metadata' => $this->generateMetadata(),
            'sent_at' => $sentAt,
            'delivered_at' => $deliveredAt,
            'read_at' => $readAt,
        ];
    }
    
    /**
     * Gera dados de metadados aleatórios para a mensagem.
     */
    protected function generateMetadata(): array
    {
        $type = fake()->randomElement(['text', 'image', 'document', 'location', 'contact']);
        
        switch ($type) {
            case 'image':
                return [
                    'type' => 'image',
                    'url' => fake()->imageUrl(),
                    'mime_type' => 'image/jpeg',
                    'size' => random_int(50000, 2000000),
                    'caption' => fake()->sentence(),
                ];
            case 'document':
                return [
                    'type' => 'document',
                    'filename' => fake()->word() . '.pdf',
                    'mime_type' => 'application/pdf',
                    'size' => random_int(100000, 5000000),
                ];
            case 'location':
                return [
                    'type' => 'location',
                    'latitude' => fake()->latitude(),
                    'longitude' => fake()->longitude(),
                    'address' => fake()->address(),
                ];
            case 'contact':
                return [
                    'type' => 'contact',
                    'name' => fake()->name(),
                    'phone' => fake()->phoneNumber(),
                ];
            default: // text
                return [
                    'type' => 'text',
                    'is_forwarded' => fake()->boolean(20),
                    'reply_to' => random_int(1, 100) <= 30 ? random_int(1, 100) : null,
                ];
        }
    }
}
