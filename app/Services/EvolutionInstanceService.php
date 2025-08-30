<?php

namespace App\Services;

use App\Models\Instance;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionInstanceService
{
    private string $baseUrl;
    private ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.evolution.endpoint', ''), '/');
        $this->apiKey = config('services.evolution.api_key');
        
        if (empty($this->apiKey)) {
            throw new \Exception('Evolution API key is not configured. Please set EVOLUTION_API_KEY in your .env file.');
        }
        
        if (empty($this->baseUrl)) {
            throw new \Exception('Evolution API endpoint is not configured. Please set EVOLUTION_API_ENDPOINT in your .env file.');
        }
    }

    /**
     * Fetch all instances from Evolution API
     */
    public function fetchInstances(): array
    {
        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->get($this->baseUrl . '/instance/fetchInstances');

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to fetch instances from Evolution API', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching instances from Evolution API', [
                'error' => $e->getMessage()
            ]);

            return [];
        }
    }

    /**
     * Import instances from Evolution API to local database
     */
    public function importInstances(): array
    {
        $evolutionInstances = $this->fetchInstances();
        $imported = [];
        $skipped = [];
        $errors = [];

        foreach ($evolutionInstances as $evolutionInstance) {
            try {
                // Check if instance already exists
                $existingInstance = Instance::where('evolution_instance_id', $evolutionInstance['id'])->first();
                
                if ($existingInstance) {
                    $skipped[] = [
                        'name' => $evolutionInstance['name'],
                        'reason' => 'Already exists'
                    ];
                    continue;
                }

                // Extract phone number from ownerJid or number field
                $phone = $this->extractPhoneNumber($evolutionInstance);
                
                // Create new instance
                $instance = Instance::create([
                    'evolution_instance_id' => $evolutionInstance['id'],
                    'name' => $evolutionInstance['name'],
                    'phone' => $phone,
                    'status' => $this->mapConnectionStatus($evolutionInstance['connectionStatus']),
                    'profile_name' => $evolutionInstance['profileName'] ?? null,
                    'profile_pic_url' => $evolutionInstance['profilePicUrl'] ?? null,
                    'integration' => $evolutionInstance['integration'] ?? 'WHATSAPP-BAILEYS',
                    'token' => $evolutionInstance['token'] ?? null,
                    'client_name' => $evolutionInstance['clientName'] ?? null,
                    'connection_status' => $evolutionInstance['connectionStatus'],
                    'disconnection_reason' => $evolutionInstance['disconnectionReasonCode'] ?? null,
                    'disconnection_at' => $evolutionInstance['disconnectionAt'] ? 
                        \Carbon\Carbon::parse($evolutionInstance['disconnectionAt']) : null,
                    'evolution_created_at' => $evolutionInstance['createdAt'] ? 
                        \Carbon\Carbon::parse($evolutionInstance['createdAt']) : null,
                    'evolution_updated_at' => $evolutionInstance['updatedAt'] ? 
                        \Carbon\Carbon::parse($evolutionInstance['updatedAt']) : null,
                    // Default scheduling values
                    'timezone' => 'America/Sao_Paulo',
                    'allowed_days' => 127, // All days
                    'initial_schedule' => '08:00',
                    'final_schedule' => '18:00',
                    'min_interval_seconds' => 3600, // 1 hour
                    'max_messages_per_day' => 10,
                    'jitter_seconds' => 300, // 5 minutes
                    'priority' => 0,
                    'temperature' => 0.7
                ]);

                $imported[] = [
                    'id' => $instance->id,
                    'name' => $instance->name,
                    'phone' => $instance->phone,
                    'status' => $instance->status
                ];

            } catch (\Exception $e) {
                $errors[] = [
                    'name' => $evolutionInstance['name'] ?? 'Unknown',
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => $errors,
            'total_processed' => count($evolutionInstances)
        ];
    }

    /**
     * Extract phone number from Evolution instance data
     */
    private function extractPhoneNumber(array $instance): ?string
    {
        // Try number field first
        if (!empty($instance['number'])) {
            return $instance['number'];
        }

        // Extract from ownerJid (format: 559984503077@s.whatsapp.net)
        if (!empty($instance['ownerJid'])) {
            $parts = explode('@', $instance['ownerJid']);
            if (count($parts) > 0) {
                return $parts[0];
            }
        }

        return null;
    }

    /**
     * Map Evolution connection status to our status
     */
    private function mapConnectionStatus(string $connectionStatus): string
    {
        return match($connectionStatus) {
            'open' => 'active',
            'close', 'connecting' => 'inactive',
            default => 'inactive'
        };
    }

    /**
     * Sync existing instances with Evolution API data
     */
    public function syncInstances(): array
    {
        $evolutionInstances = $this->fetchInstances();
        $updated = [];
        $errors = [];

        // Create a map of Evolution instances by ID
        $evolutionMap = collect($evolutionInstances)->keyBy('id');

        // Get all local instances that have evolution_instance_id
        $localInstances = Instance::whereNotNull('evolution_instance_id')->get();

        foreach ($localInstances as $localInstance) {
            try {
                $evolutionData = $evolutionMap->get($localInstance->evolution_instance_id);
                
                if (!$evolutionData) {
                    continue; // Instance not found in Evolution API
                }

                // Update local instance with fresh data
                $localInstance->update([
                    'connection_status' => $evolutionData['connectionStatus'],
                    'status' => $this->mapConnectionStatus($evolutionData['connectionStatus']),
                    'profile_name' => $evolutionData['profileName'] ?? $localInstance->profile_name,
                    'profile_pic_url' => $evolutionData['profilePicUrl'] ?? $localInstance->profile_pic_url,
                    'disconnection_reason' => $evolutionData['disconnectionReasonCode'] ?? null,
                    'disconnection_at' => $evolutionData['disconnectionAt'] ? 
                        \Carbon\Carbon::parse($evolutionData['disconnectionAt']) : null,
                    'evolution_updated_at' => $evolutionData['updatedAt'] ? 
                        \Carbon\Carbon::parse($evolutionData['updatedAt']) : null,
                ]);

                $updated[] = [
                    'id' => $localInstance->id,
                    'name' => $localInstance->name,
                    'status' => $localInstance->status
                ];

            } catch (\Exception $e) {
                $errors[] = [
                    'name' => $localInstance->name,
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'updated' => $updated,
            'errors' => $errors,
            'total_processed' => $localInstances->count()
        ];
    }
}
