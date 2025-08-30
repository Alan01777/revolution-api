<?php

namespace App\Http\Controllers;

use App\Services\EvolutionInstanceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class EvolutionInstanceController extends Controller
{
    private EvolutionInstanceService $evolutionService;

    public function __construct(EvolutionInstanceService $evolutionService)
    {
        $this->evolutionService = $evolutionService;
    }

    /**
     * Show the import instances page
     */
    public function import(): View
    {
        return view('instances.import');
    }

    /**
     * Fetch instances from Evolution API and return as JSON
     */
    public function fetch(): JsonResponse
    {
        $instances = $this->evolutionService->fetchInstances();
        
        return response()->json([
            'success' => true,
            'instances' => $instances,
            'count' => count($instances)
        ]);
    }

    /**
     * Import selected instances from Evolution API
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'instances' => 'required|array',
            'instances.*' => 'required|string' // Evolution instance IDs
        ]);

        $selectedIds = $request->input('instances');
        $allInstances = $this->evolutionService->fetchInstances();
        
        // Filter only selected instances
        $selectedInstances = array_filter($allInstances, function($instance) use ($selectedIds) {
            return in_array($instance['id'], $selectedIds);
        });

        $imported = [];
        $skipped = [];
        $errors = [];

        foreach ($selectedInstances as $evolutionInstance) {
            try {
                // Check if instance already exists
                $existingInstance = \App\Models\Instance::where('evolution_instance_id', $evolutionInstance['id'])->first();
                
                if ($existingInstance) {
                    $skipped[] = [
                        'name' => $evolutionInstance['name'],
                        'reason' => 'Already exists'
                    ];
                    continue;
                }

                // Extract phone number from ownerJid or number field
                $phone = $this->extractPhoneNumber($evolutionInstance);
                
                // Create new instance without evolution_connection_id for now
                $instanceData = [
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
                    'temperature' => 'cold' // Use enum value instead of decimal
                ];

                $instance = \App\Models\Instance::create($instanceData);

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

        return response()->json([
            'success' => true,
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => $errors,
            'total_processed' => count($selectedInstances)
        ]);
    }

    /**
     * Sync existing instances with Evolution API
     */
    public function sync(): JsonResponse
    {
        $result = $this->evolutionService->syncInstances();
        
        return response()->json([
            'success' => true,
            'message' => 'Instances synchronized successfully',
            'updated' => $result['updated'],
            'errors' => $result['errors'],
            'total_processed' => $result['total_processed']
        ]);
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
}
