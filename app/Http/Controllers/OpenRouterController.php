<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OpenRouterController extends Controller
{
    /**
     * Mostra a página de configuração do OpenRouter.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $config = [
            'endpoint' => config('services.openrouter.endpoint'),
            'api_key' => config('services.openrouter.api_key') ? '***' : null,
        ];
        
        return view('openrouter.config', [
            'config' => $config
        ]);
    }
    
    /**
     * Mostra informações sobre configuração via .env
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        return redirect()->route('openrouter.config')
            ->with('info', 'As configurações do OpenRouter agora são feitas através das variáveis de ambiente OPENROUTER_API_ENDPOINT e OPENROUTER_API_KEY no arquivo .env');
    }
    
    /**
     * Testa a conexão com o OpenRouter usando configurações do .env
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function test(Request $request)
    {
        $apiKey = config('services.openrouter.api_key');
        $endpoint = config('services.openrouter.endpoint');
        
        if (!$apiKey || !$endpoint) {
            return response()->json([
                'success' => false, 
                'message' => 'Configuração do OpenRouter não encontrada no .env'
            ]);
        }
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ])->post($endpoint, [
                'model' => 'openai/gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => 'Você é um assistente útil.'
                    ],
                    [
                        'role' => 'user',
                        'content' => 'Diga "Conexão bem-sucedida!" em uma palavra.'
                    ]
                ],
                'max_tokens' => 10
            ]);
            
            if ($response->successful()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Conexão com OpenRouter estabelecida com sucesso!', 
                    'data' => $response->json()
                ]);
            } else {
                return response()->json([
                    'success' => false, 
                    'message' => 'Falha na comunicação com OpenRouter: ' . $response->status(), 
                    'data' => $response->json()
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Erro ao conectar com OpenRouter: ' . $e->getMessage()
            ]);
        }
    }
}
