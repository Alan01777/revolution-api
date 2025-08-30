<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
    /**
     * Gera conteúdo para mensagem usando a API OpenRouter.
     *
     * @param string $prompt O prompt para gerar o conteúdo
     * @param array $options Opções adicionais (modelo, tokens máximos, etc)
     * @return string|null Conteúdo gerado ou null em caso de falha
     */
    public function generateContent(string $prompt, array $options = []): ?string
    {
        $openrouterEndpoint = config('openrouter.api_endpoint');
        $openrouterApiKey = config('openrouter.api_key');
        
        Log::info('OpenRouterService: Gerando conteúdo', [
            'prompt' => $prompt,
            'options' => $options
        ]);

        if (!$openrouterEndpoint || !$openrouterApiKey) {
            Log::warning('Configuração do OpenRouter não encontrada');
            return $this->getDefaultContent();
        }
        
        try {
            $model = $options['model'] ?? config('openrouter.default_model', 'openai/gpt-3.5-turbo');
            $maxTokens = $options['max_tokens'] ?? 150;
            $temperature = $options['temperature'] ?? config('openrouter.default_temperature', 0.8);
            $topP = $options['top_p'] ?? config('openrouter.default_top_p', 0.9);
            $presencePenalty = $options['presence_penalty'] ?? config('openrouter.default_presence_penalty', 0.4);
            $frequencyPenalty = $options['frequency_penalty'] ?? config('openrouter.default_frequency_penalty', 0.6);
            
            $payload = [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => 'Você é uma pessoa brasileira, responde de forma natural e breve (1–2 frases), variando o tom, sem positividade excessiva, no máximo 0–1 emoji quando fizer sentido, e evita repetir temas. Se houver contexto, responda de modo coerente ao histórico.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
                'top_p' => $topP,
                'presence_penalty' => $presencePenalty,
                'frequency_penalty' => $frequencyPenalty,
            ];
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $openrouterApiKey,
                'Content-Type' => 'application/json'
            ])->post($openrouterEndpoint, $payload);
            
            if ($response->successful()) {
                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? null;
                
                if (!$content) {
                    Log::warning('OpenRouter retornou resposta vazia', [
                        'response' => $data
                    ]);
                    return $this->getDefaultContent();
                }
                
                return $content;
            } else {
                Log::error('Falha ao gerar mensagem via OpenRouter', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
                return $this->getDefaultContent();
            }
        } catch (\Exception $e) {
            Log::error('Erro ao conectar com OpenRouter: ' . $e->getMessage());
            return $this->getDefaultContent();
        }
    }
    
    /**
     * Fornece conteúdo padrão quando a geração falha.
     *
     * @return string
     */
    private function getDefaultContent(): string
    {
        $messages = [
            "Oi, tudo certo por aí?",
            "Como você tá?",
            "E aí, novidades?",
            "O que me conta de bom hoje?",
            "Tava pensando em você. Tudo bem?",
        ];
        
        return $messages[array_rand($messages)];
    }
}
