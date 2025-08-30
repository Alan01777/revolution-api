<?php

namespace App\Services;

use App\Models\Instance;
use App\Models\Message;
use Illuminate\Support\Facades\Log;

class MessageOrchestrator
{
    private OpenRouterService $openRouter;
    private EvolutionApiService $evolution;

    public function __construct(OpenRouterService $openRouter, EvolutionApiService $evolution)
    {
        $this->openRouter = $openRouter;
        $this->evolution = $evolution;
    }

    /**
     * Gera uma mensagem via OpenRouter e envia da instância $from para a instância $to.
     * Retorna o modelo Message persistido e o sucesso do envio.
     */
    public function generateAndSend(Instance $from, Instance $to, array $options = []): array
    {
    // Prompt e parâmetros padrão visando respostas naturais, curtas e sem exageros
    $basePrompt = $options['prompt'] ?? sprintf(
        'Você é %s respondendo para %s. Escreva 1–2 frases naturais em PT‑BR, tom casual e realista, sem exageros ou clichês. Evite positividade excessiva; use 0–1 emoji só se fizer sentido. Se houver histórico abaixo, continue o papo de forma coerente como %s respondendo para %s, e às vezes puxe assunto com uma pergunta leve.',
        $from->name,
        $to->name,
        $from->name,
        $to->name
    );
    $model = $options['model'] ?? config('openrouter.default_model', 'openai/gpt-3.5-turbo');
    // Defaults para variar o tom e evitar repetições
    $options['temperature'] = $options['temperature'] ?? 0.8;
    $options['top_p'] = $options['top_p'] ?? 0.9;
    $options['presence_penalty'] = $options['presence_penalty'] ?? 0.4;
    $options['frequency_penalty'] = $options['frequency_penalty'] ?? 0.6;

        $historyLines = '';
        $historyCount = (int)($options['history'] ?? 0);
        if ($historyCount > 0) {
            $historyLines = $this->buildHistoryContext($from, $to, $historyCount);
        }

        $composedPrompt = $basePrompt;
        if ($historyLines !== '') {
            $composedPrompt .= sprintf(
                "\n\nHistórico da conversa entre %s e %s (do mais antigo ao mais novo):\n%s\n\nAgora responda como %s:",
                $from->name,
                $to->name,
                $historyLines,
                $from->name
            );
        } else {
            $composedPrompt .= sprintf("\n\nResponda como %s:", $from->name);
        }

        Log::info('OpenRouterService: Gerando conteúdo', [
            'prompt' => $composedPrompt,
            'options' => $options,
        ]);

        // Ensure model flows to OpenRouter
        $options['model'] = $model;

        $content = $this->openRouter->generateContent($composedPrompt, $options);
        Log::info('OpenRouterService: Conteúdo gerado', [
            'prompt' => $composedPrompt,
            'content' => $content
        ]);

        if (!$content || trim($content) === '') {
            $content = 'Olá! Tudo bem por aí?';
        }

        // Pós-processamento leve para limitar emojis, remover hashtags e exageros
        try {
            $content = \App\Support\TextToning::sanitize($content);
        } catch (\Throwable $e) {
            // Não falhar o fluxo por erro de sanitização
        }

        $message = Message::create([
            'instance_id' => $from->id,
            'receiver_instance_id' => $to->id,
            'recipient_phone' => $to->phone,
            'content' => $content,
            'message_type' => 'text',
            'status' => 'queued',
            'created_at' => now(),
            'updated_at' => now(),
            'generation_prompt' => $composedPrompt,
            'model_used' => $model,
            'metadata' => [
                'origin' => 'openrouter',
                'options' => $options,
            ],
        ]);

        $sent = $this->evolution->sendMessage($message);

        return ['message' => $message, 'sent' => $sent];
    }

    /**
     * Seleciona uma instância aleatória que compartilha pelo menos um grupo com a instância $from.
     * Opcionalmente restrinja a um groupId específico.
     */
    public function pickRandomPeer(Instance $from, ?int $groupId = null): ?Instance
    {
        $groupIds = $from->instanceGroups()->pluck('instance_groups.id');
        if ($groupIds->isEmpty()) {
            return null;
        }

        if ($groupId !== null && !$groupIds->contains($groupId)) {
            // Sender is not part of the requested group
            return null;
        }

        $query = Instance::query()
            ->where('id', '!=', $from->id)
            ->where('status', 'active')
            ->whereHas('instanceGroups', function ($q) use ($groupIds, $groupId) {
                if ($groupId !== null) {
                    $q->where('instance_groups.id', $groupId);
                } else {
                    $q->whereIn('instance_groups.id', $groupIds);
                }
            });

        return $query->inRandomOrder()->first();
    }

    /**
     * Monta um contexto textual com as últimas N mensagens entre as duas instâncias.
     */
    private function buildHistoryContext(Instance $from, Instance $to, int $limit): string
    {
        $limit = max(1, min($limit, 50));
        $messages = Message::query()
            ->where(function ($q) use ($from, $to) {
                $q->where('instance_id', $from->id)
                  ->where('receiver_instance_id', $to->id);
            })
            ->orWhere(function ($q) use ($from, $to) {
                $q->where('instance_id', $to->id)
                  ->where('receiver_instance_id', $from->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->reverse(); // from oldest to newest

        if ($messages->isEmpty()) {
            return '';
        }

        $lines = [];
        foreach ($messages as $m) {
            $body = trim((string)($m->content ?? ''));
            if ($body === '') continue;
            $sender = $m->instance_id === $from->id ? $from->name : $to->name;
            $lines[] = sprintf('%s: %s', $sender, $body);
        }

        return implode("\n", $lines);
    }
}
