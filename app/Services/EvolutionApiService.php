<?php

namespace App\Services;

use App\Models\Instance;
use App\Models\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionApiService
{
    /**
     * Envia uma mensagem de texto diretamente através da Evolution API.
     *
     * @param Instance $instance A instância que envia a mensagem
     * @param string $recipientPhone O telefone do destinatário
     * @param string $content O conteúdo da mensagem
     * @return array Resultado da operação com status e mensagem
     */
    public function sendTextMessage(Instance $instance, string $recipientPhone, string $content): array
    {
        try {
            $evolutionEndpoint = config('services.evolution.endpoint');
            $evolutionApiKey = config('services.evolution.api_key');

            if (!$evolutionEndpoint || !$evolutionApiKey) {
                Log::error('Configuração da Evolution API não encontrada', [
                    'instance_id' => $instance->id,
                    'instance_name' => $instance->name
                ]);

                return [
                    'success' => false,
                    'message' => 'Configuração da Evolution API não encontrada'
                ];
            }

            // Preparar o endpoint e os headers
            $endpoint = rtrim($evolutionEndpoint, '/') . '/message/sendText/' . $instance->name;
            $headers = [
                'Content-Type' => 'application/json',
                'apikey' => $evolutionApiKey,
            ];

            // Log detalhado para depuração da configuração da API
            Log::info("Detalhes da conexão API", [
                'endpoint_base' => $evolutionEndpoint,
                'endpoint_completo' => $endpoint,
                'instance_name' => $instance->name
            ]);

            // Payload para texto (rota sendText exige campo 'text' na raiz)
            $payload = [
                'number' => $recipientPhone,
                'options' => [
                    'delay' => 1200, // Atraso em ms
                    'presence' => 'composing', // Simular digitação
                ],
                'text' => $content,
            ];

            // Log de tentativa de envio
            Log::info("Tentando enviar mensagem em tempo real via Evolution API", [
                'sender' => $instance->phone,
                'recipient' => $recipientPhone,
                'endpoint' => $endpoint
            ]);

            // Fazer a chamada API
            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post($endpoint, $payload);

            // Verificar se foi bem-sucedido
            if ($response->successful()) {
                Log::info("Mensagem enviada com sucesso", [
                    'instance' => $instance->name,
                    'recipient' => $recipientPhone,
                    'response' => $response->json(),
                ]);

                return [
                    'success' => true,
                    'message' => 'Mensagem enviada com sucesso',
                    'data' => $response->json()
                ];
            } else {
                Log::error("Falha ao enviar mensagem", [
                    'instance' => $instance->name,
                    'recipient' => $recipientPhone,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Falha ao enviar mensagem: ' . $response->status(),
                    'error' => $response->body(),
                    'error_code' => $response->status()
                ];
            }
        } catch (\Exception $e) {
            Log::error("Exceção ao enviar mensagem: {$e->getMessage()}", [
                'instance' => $instance->name,
                'recipient' => $recipientPhone,
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Erro ao enviar mensagem: ' . $e->getMessage(),
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }
    }

    /**
     * Envia uma mensagem através da Evolution API usando objeto Message.
     *
     * @param Message $message
     * @return bool
     */
    public function sendMessage(Message $message): bool
    {
        try {
            // Obtenha a instância de envio
            $instance = $message->instance;
            $evolutionEndpoint = config('services.evolution.endpoint');
            $evolutionApiKey = config('services.evolution.api_key');

            // Preparar o endpoint e os headers
            $endpoint = rtrim($evolutionEndpoint, '/') . '/message/sendText/' . $instance->name;
            $headers = [
                'Content-Type' => 'application/json',
                'apikey' => $evolutionApiKey,
            ];

            // Preparar os dados de acordo com o tipo de mensagem
            $payload = $this->preparePayload($message);

            // Log de tentativa de envio
            Log::info("Tentando enviar mensagem #{$message->id} via Evolution API", [
                'sender' => $instance->phone,
                'recipient' => $message->recipient_phone,
                'endpoint' => $endpoint
            ]);
            // Removido dd() de depuração

            // Fazer a chamada API
            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post($endpoint, $payload);

            // Verificar se foi bem-sucedido
            if ($response->successful()) {
                // Atualizar status da mensagem
                $message->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'metadata' => array_merge($message->metadata ?? [], [
                        'evolution_response' => $response->json(),
                    ]),
                ]);

                Log::info("Mensagem #{$message->id} enviada com sucesso", [
                    'response' => $response->json(),
                ]);

                return true;
            } else {
                // Mensagem de erro específica para 404
                $errorMessage = $response->status() == 404
                    ? "Falha ao enviar: Endpoint ou instância não encontrada (404). Verifique se a instância '{$instance->name}' existe no servidor Evolution API."
                    : 'Falha ao enviar: ' . $response->status() . ' - ' . $response->body();

                // Registrar falha
                $message->update([
                    'status' => 'failed',
                    'metadata' => array_merge($message->metadata ?? [], [
                        'error' => $response->body(),
                        'error_code' => $response->status(),
                    ]),
                    'error_message' => $errorMessage,
                ]);

                Log::error("Falha ao enviar mensagem #{$message->id}", [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'instance_name' => $instance->name,
                    'api_endpoint' => $endpoint
                ]);

                return false;
            }
        } catch (\Exception $e) {
            // Registrar exceção
            $message->update([
                'status' => 'failed',
                'metadata' => array_merge($message->metadata ?? [], [
                    'exception' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]),
                'error_message' => 'Exceção: ' . $e->getMessage(),
            ]);

            Log::error("Exceção ao enviar mensagem #{$message->id}: {$e->getMessage()}", [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Prepara o payload para envio com base no tipo de mensagem.
     *
     * @param Message $message
     * @return array
     */
    private function preparePayload(Message $message): array
    {
        // Número de telefone do destinatário
        $recipientPhone = $message->recipient_phone;

        // Payload padrão
        $payload = [
            'number' => $recipientPhone,
            'options' => [
                'delay' => 1200, // Atraso em ms
                'presence' => 'composing', // Simular digitação
            ],
        ];

        // Modificar payload com base no tipo de mensagem
        switch ($message->message_type) {
            case 'text':
                // Para a rota /message/sendText/{instance}, a API espera 'text' na raiz
                $payload['text'] = $message->content;
                break;

            case 'media':
                // Implementar lógica para mídia aqui
                // Ex: imagens, vídeos, áudio
                if (isset($message->metadata['type']) && $message->metadata['type'] === 'image') {
                    $payload['mediaMessage'] = [
                        'image' => [
                            'url' => $message->metadata['url'] ?? '',
                            'caption' => $message->content,
                        ],
                    ];
                }
                break;

            case 'template':
                // Implementar lógica para templates
                $payload['templateMessage'] = [
                    'templateId' => $message->metadata['template_id'] ?? '',
                    'components' => $message->metadata['components'] ?? [],
                ];
                break;

            case 'interactive':
                // Implementar lógica para botões e listas
                $payload['interactiveMessage'] = $message->metadata['interactive'] ?? [];
                break;

            default:
                // Fallback para texto simples
                $payload['textMessage'] = [
                    'text' => $message->content
                ];
        }

        return $payload;
    }

    /**
     * Atualiza o status de entrega de uma mensagem.
     *
     * @param Message $message
     * @param string $status
     * @return bool
     */
    public function updateMessageStatus(Message $message, string $status): bool
    {
        $validStatus = ['delivered', 'read', 'failed'];

        if (!in_array($status, $validStatus)) {
            return false;
        }

        $updates = ['status' => $status];

        if ($status === 'delivered') {
            $updates['delivered_at'] = now();
        } elseif ($status === 'read') {
            $updates['read_at'] = now();
            // Se a mensagem foi lida, também foi entregue
            if (!$message->delivered_at) {
                $updates['delivered_at'] = now();
            }
        }

        $message->update($updates);
        return true;
    }

    /**
     * Verifica se a Evolution API está online e funcionando.
     *
     * @return bool
     */
    public function isApiOnline(): bool
    {
        try {
            $evolutionEndpoint = config('services.evolution.endpoint');
            $evolutionApiKey = config('services.evolution.api_key');
            
            $endpoint = rtrim($evolutionEndpoint, '/') . '/instance/info';
            $response = Http::withHeaders([
                'apikey' => $evolutionApiKey,
            ])->get($endpoint);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Erro ao verificar status da API: {$e->getMessage()}");
            return false;
        }
    }
}
