<?php

namespace App\Console\Commands;

use App\Models\Message;
use Illuminate\Console\Command;

class BackfillMessageAudit extends Command
{
    protected $signature = 'messages:backfill-audit {--dry-run : Do not write, only report} {--limit=500}';
    protected $description = 'Backfill generation_prompt and model_used from metadata for existing messages.';

    public function handle(): int
    {
        $dry = (bool)$this->option('dry-run');
        $limit = (int)$this->option('limit');

        $query = Message::query()
            ->where(function ($q) {
                $q->whereNull('generation_prompt')->orWhere('generation_prompt', '');
            })
            ->orWhere(function ($q) {
                $q->whereNull('model_used')->orWhere('model_used', '');
            })
            ->orderBy('id', 'desc')
            ->limit($limit);

        $affected = 0;
        $updated = 0;

        $query->chunkById(200, function ($messages) use (&$affected, &$updated, $dry) {
            foreach ($messages as $m) {
                $affected++;
                $meta = is_array($m->metadata) ? $m->metadata : [];
                $prompt = $m->generation_prompt;
                if (!$prompt || $prompt === '') {
                    $prompt = $meta['prompt'] ?? null;
                }
                $model = $m->model_used;
                if (!$model || $model === '') {
                    $model = $meta['options']['model'] ?? null;
                }

                $changes = [];
                if ($prompt && $prompt !== $m->generation_prompt) {
                    $changes['generation_prompt'] = $prompt;
                }
                if ($model && $model !== $m->model_used) {
                    $changes['model_used'] = $model;
                }

                if (!empty($changes)) {
                    if ($dry) {
                        $this->line("[#{$m->id}] would update: " . json_encode($changes));
                    } else {
                        $m->forceFill($changes)->save();
                    }
                    $updated++;
                }
            }
        });

        $this->info("Scanned up to {$affected} message(s); updated {$updated}.");
        if ($dry) {
            $this->info('Dry-run mode: no changes were written.');
        }
        return self::SUCCESS;
    }
}
