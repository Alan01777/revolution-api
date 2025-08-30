<?php

namespace App\Console\Commands;

use App\Models\Instance;
use App\Services\MessageOrchestrator;
use Illuminate\Console\Command;

class SendMessagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'evo:send-test
        {from : Instance ID or name (sender)}
        {to? : Instance ID or name (receiver). Omit to pick a random peer in group}
        {--group= : Restrict to a specific group id when picking random peer}
        {--prompt= : Prompt to generate content}
        {--history=5 : How many recent messages to include as context}
        {--count=1 : How many messages to send}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a message via OpenRouter and send it from one instance to another (basic test).';

    private MessageOrchestrator $orchestrator;

    public function __construct(MessageOrchestrator $orchestrator)
    {
        parent::__construct();
        $this->orchestrator = $orchestrator;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $fromArg = $this->argument('from');
        $toArg = $this->argument('to');
    $prompt = $this->option('prompt'); // deixa o orquestrador aplicar o prompt neutro por padrão
        $count = (int)($this->option('count') ?? 1);
        $history = (int)($this->option('history') ?? 0);
        $groupId = $this->option('group') !== null ? (int)$this->option('group') : null;

        $from = $this->resolveInstance($fromArg);
        $to = $toArg ? $this->resolveInstance($toArg) : null;

        if (!$from) {
            $this->error("Sender instance not found: {$fromArg}");
            return 1;
        }
        if (!$to) {
            $to = $this->orchestrator->pickRandomPeer($from, $groupId);
            if (!$to) {
                $this->error('No eligible peer found in the same group.');
                return 1;
            }
        }
        if (empty($to->phone)) {
            $this->error('Receiver instance has no phone configured.');
            return 1;
        }

        $this->info("Sending {$count} message(s) from '{$from->name}' to '{$to->name}'...");

        $successes = 0;
        for ($i = 0; $i < $count; $i++) {
            $result = $this->orchestrator->generateAndSend($from, $to, [
                // passa prompt somente se fornecido para usar o padrão natural do orquestrador caso contrário
                ...(isset($prompt) && $prompt !== '' ? ['prompt' => $prompt] : []),
                'history' => $history,
            ]);

            $message = $result['message'];
            $sent = (bool)$result['sent'];

            if ($sent) {
                $successes++;
                $this->line("[#{$message->id}] Sent: {$message->content}");
            } else {
                $details = [];
                if (!empty($message->error_message)) {
                    $details[] = $message->error_message;
                }
                $meta = $message->metadata ?? [];
                if (isset($meta['error_code'])) {
                    $details[] = 'HTTP ' . $meta['error_code'];
                }
                if (isset($meta['error'])) {
                    // Limit body length to avoid noisy output
                    $body = is_string($meta['error']) ? $meta['error'] : json_encode($meta['error']);
                    $details[] = mb_strimwidth($body, 0, 500, '…');
                }
                $suffix = $details ? ' ' . implode(' | ', $details) : '';
                $this->warn("[#{$message->id}] Failed to send. Status: {$message->status}.{$suffix}");
            }
        }

        $this->info("Done. {$successes}/{$count} sent successfully.");
        return $successes === $count ? 0 : 2;
    }

    private function resolveInstance(string $arg): ?Instance
    {
        if (is_numeric($arg)) {
            return Instance::find((int)$arg);
        }
        return Instance::where('name', $arg)->first();
    }
}
