<?php

namespace App\Jobs;

use App\Models\Instance;
use App\Services\MessageOrchestrator;
use App\Support\InstanceScheduling;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessInstanceSend implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 60;
    public int $tries = 3;

    public function __construct(
        public int $instanceId,
        public ?int $groupId = null,
        public int $history = 0,
        public ?string $prompt = null
    ) {
        $this->onQueue(config('queue.connections.database.queue', 'default'));
    }

    public function handle(MessageOrchestrator $orchestrator): void
    {
        $from = Instance::find($this->instanceId);
        if (!$from) {
            Log::warning('Job skipped: instance not found', ['instanceId' => $this->instanceId]);
            return;
        }

        Log::info('Job started for instance', ['instanceId' => $from->id, 'name' => $from->name]);

        try {
            $reasons = InstanceScheduling::reasonsNotEligible($from);
            if (!empty($reasons)) {
                $next = InstanceScheduling::computeNextEligibleTime($from);
                $from->update(['next_send_at' => $next]);
                Log::info('Instance not eligible now', [
                    'instanceId' => $from->id,
                    'next_send_at' => $next,
                    'reasons' => $reasons,
                ]);
                return;
            }

            // Pick a peer within groups
            $to = $orchestrator->pickRandomPeer($from, $this->groupId);
            if (!$to || empty($to->phone)) {
                // No eligible peer; try again later
                $from->update(['next_send_at' => now()->addMinutes(5)]);
                Log::warning('No peer available for instance', ['instanceId' => $from->id]);
                return;
            }

            // Check if we should apply response cooldown to simulate human behavior
            if (InstanceScheduling::shouldApplyResponseCooldown($from, $to)) {
                // Use the recipient's cooldown settings since they're the ones who would be responding
                $cooldownMinutes = random_int(1, 5);
                $cooldownUntil = now()->addMinutes($cooldownMinutes);
                
                $from->update([
                    'cooldown_until' => $cooldownUntil,
                    'next_send_at' => $cooldownUntil
                ]);
                
                Log::info('Response cooldown applied to avoid rapid responses', [
                    'fromInstanceId' => $from->id,
                    'toInstanceId' => $to->id,
                    'cooldownMinutes' => $cooldownMinutes,
                    'cooldownUntil' => $cooldownUntil->toDateTimeString(),
                    'message' => 'Applied cooldown to maintain natural conversation flow'
                ]);
                
                // Schedule a new attempt after cooldown
                self::dispatch($from->id, $this->groupId, $this->history, $this->prompt)
                    ->delay($cooldownUntil);
                    
                return;
            }

            $args = [
                'history' => $this->history,
            ];
            if (!empty($this->prompt)) {
                $args['prompt'] = $this->prompt;
            }
            $result = $orchestrator->generateAndSend($from, $to, $args);

            $sent = (bool)($result['sent'] ?? false);
            $jitter = max(0, (int)($from->jitter_seconds ?? 0));
            $minInterval = max(0, (int)($from->min_interval_seconds ?? 0));
            $delay = $minInterval + ($jitter ? random_int(0, $jitter) : 0);

            if ($sent) {
                // Reset daily counter if a new day in instance timezone
                InstanceScheduling::normalizeDailyCounter($from);

                $from->increment('daily_sent_count');
                
                // Calculate next optimal send time for uniform distribution
                $nextSendTime = InstanceScheduling::computeNextEligibleTime($from);
                
                $from->update([
                    'last_sent_at' => now(),
                    'next_send_at' => $nextSendTime,
                ]);
                
                Log::info('Message sent successfully', [
                    'instanceId' => $from->id, 
                    'daily_count' => $from->daily_sent_count,
                    'daily_limit' => $from->max_messages_per_day,
                    'next_send_at' => $nextSendTime
                ]);
            } else {
                // Backoff a bit before next attempt
                $from->update([
                    'cooldown_until' => now()->addMinutes(2),
                    'next_send_at' => now()->addMinutes(2),
                ]);
                Log::error('Message send failed; cooldown applied', ['instanceId' => $from->id]);
            }
        } finally {
            // Always release the sending lock
            $from->forceFill(['sending_lock_until' => null])->save();
            Log::info('Job finished for instance', ['instanceId' => $from->id]);
        }
    }
}
