<?php

namespace App\Console\Commands;

use App\Jobs\ProcessInstanceSend;
use App\Models\Instance;
use App\Support\InstanceScheduling;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScheduleInstanceSends extends Command
{
    protected $signature = 'evo:schedule-sends {--limit=100} {--group=} {--history=5} {--prompt=}';
    protected $description = 'Enqueue jobs for eligible instances to send messages.';

    public function handle(): int
    {
        $limit = (int)$this->option('limit');
        $groupId = $this->option('group');
        $history = (int)$this->option('history');
        $prompt = $this->option('prompt');

        $now = now();

        $eligible = Instance::query()
            ->where('status', 'active')
            ->whereNotNull('phone')
            ->where(function($q) {
                $q->whereNotNull('evolution_instance_id')
                  ->orWhereNotNull('phone'); // Allow instances without evolution_instance_id for testing
            })
            ->where(function($q) use ($now) {
                $q->whereNull('sending_lock_until')->orWhere('sending_lock_until', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('paused_until')->orWhere('paused_until', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('cooldown_until')->orWhere('cooldown_until', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('next_send_at')->orWhere('next_send_at', '<=', $now);
            })
            ->orderBy('next_send_at')
            ->limit($limit)
            ->get();

        // Humanization knobs via env
        $sendProb = max(0.0, min(1.0, (float) env('SCHEDULER_SEND_PROB', 0.8)));
        $skipDelayMin = max(1, (int) env('SCHEDULER_SKIP_DELAY_MIN', 1));
        $skipDelayMax = max($skipDelayMin, (int) env('SCHEDULER_SKIP_DELAY_MAX', 5));

        $count = 0;
        $skipped = 0;
        foreach ($eligible as $i) {
            // probabilistic skip to emulate human delay
            $roll = mt_rand() / mt_getrandmax();
            if ($roll > $sendProb) {
                $defer = random_int($skipDelayMin, $skipDelayMax);
                $i->update(['next_send_at' => now()->addMinutes($defer)]);
                $skipped++;
                continue;
            }

            $locked = DB::table('instances')
                ->where('id', $i->id)
                ->where(function($q) use ($now) {
                    $q->whereNull('sending_lock_until')->orWhere('sending_lock_until', '<=', $now);
                })
                ->update(['sending_lock_until' => $now->copy()->addMinutes(2)]);

            if ($locked) {
                // Double-check reasons quickly to avoid wasting a job slot
                if (empty(InstanceScheduling::reasonsNotEligible($i))) {
                    ProcessInstanceSend::dispatch($i->id, $groupId ? (int)$groupId : null, $history, $prompt);
                    $count++;
                } else {
                    // Release lock if became ineligible meanwhile
                    DB::table('instances')->where('id', $i->id)->update(['sending_lock_until' => null]);
                }
            }
        }

        Log::info('Scheduler enqueued instances', [
            'timestamp' => $now->toDateTimeString(),
            'eligible_scanned' => $eligible->count(),
            'enqueued' => $count,
            'randomly_skipped' => $skipped,
            'sendProb' => $sendProb,
            'groupId' => $groupId,
        ]);

        $this->info("Enqueued {$count} instance(s). Skipped {$skipped} by randomization.");
        return Command::SUCCESS;
    }
}
