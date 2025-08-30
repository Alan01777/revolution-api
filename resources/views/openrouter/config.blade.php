<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Configuração do OpenRouter') }}
        </h2>
    </x-slot>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-evolution-800/50 border border-evolution-700 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-evolution-800/30 border-b border-evolution-600">
                @if(session('success'))
                    <div class="bg-green-900/50 border border-green-600 text-green-300 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-900/50 border border-blue-600 text-blue-300 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('info') }}</span>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-4 bg-green-900/50 border border-green-600 text-green-300 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('status') }}</span>
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-900/50 border border-red-600 text-red-300 px-4 py-3 rounded relative" role="alert">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="bg-yellow-900/50 border border-yellow-600 text-yellow px-4 py-3 rounded relative mb-6">
                    <strong class="text-white">Configuração via Variáveis de Ambiente</strong>
                    <p class="mt-2 text-white">As configurações do OpenRouter agora são feitas através do arquivo <code class="bg-evolution-700 text-yellow-200 px-1 py-0.5 rounded">.env</code>:</p>
                    <div class="mt-3 bg-gray-800 text-green-400 p-3 rounded text-sm font-mono">
                        <div>OPENROUTER_API_ENDPOINT={{ $config['endpoint'] ?? 'https://openrouter.ai/api/v1/chat/completions' }}</div>
                        <div>OPENROUTER_API_KEY=sua_chave_aqui</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg">
                        <h4 class="font-medium text-white mb-2">Status da Configuração</h4>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full {{ $config['endpoint'] ? 'bg-green-500' : 'bg-red-500' }} mr-2"></span>
                                <span class="text-sm text-gray-300">Endpoint: {{ $config['endpoint'] ?: 'Não configurado' }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full {{ $config['api_key'] ? 'bg-green-500' : 'bg-red-500' }} mr-2"></span>
                                <span class="text-sm text-gray-300">API Key: {{ $config['api_key'] ? 'Configurada' : 'Não configurada' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg">
                        <h4 class="font-medium text-white mb-2">Teste de Conexão</h4>
                        <p class="text-sm text-gray-300 mb-3">Teste se as configurações estão funcionando corretamente.</p>
                        <button type="button" id="test-connection" class="px-4 py-2 bg-whatsapp-600 text-white rounded-md hover:bg-whatsapp-700 disabled:opacity-50">
                            Testar Conexão
                        </button>
                    </div>
                </div>

                    <div class="mt-6">
                        <h4 class="text-lg font-medium text-white mb-2">Como usar</h4>
                        <p class="mb-3 text-gray-300">
                            O OpenRouter é usado para gerar mensagens automáticas em tempo real no sistema EvoHeater.
                            Configure corretamente as credenciais para permitir a geração de mensagens realistas e personalizadas.
                        </p>
                        <h5 class="font-medium text-white mt-4 mb-2">Comandos disponíveis</h5>
                        <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-md">
                            <p class="text-sm mb-2 text-gray-300"><code class="bg-evolution-600 text-blue-300 px-1 py-0.5 rounded">php artisan app:send-messages</code> - Gera e envia mensagens em tempo real</p>
                            <p class="text-gray-400 text-xs mb-3">Opções disponíveis:</p>
                            <ul class="list-disc text-xs text-gray-400 pl-5">
                                <li><code>--limit=50</code>: Define o número máximo de mensagens a serem enviadas</li>
                                <li><code>--instance=ID</code>: Filtra por uma instância específica</li>
                                <li><code>--group=ID</code>: Filtra por um grupo de instâncias</li>
                                <li><code>--dry-run</code>: Simula o envio sem enviar realmente as mensagens</li>
                                <li><code>--local-text</code>: Usa textos predefinidos localmente em vez da API OpenRouter</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-6 hidden" id="test-result">
                        <h4 class="text-lg font-medium text-white mb-2">Resultado do Teste</h4>
                        <div id="test-result-message"></div>
                        <pre id="test-result-data" class="bg-evolution-700/50 border border-evolution-600 text-gray-300 p-3 rounded-md mt-2 text-sm overflow-auto max-h-48"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const testButton = document.getElementById('test-connection');
            const resultDiv = document.getElementById('test-result');
            const resultMessage = document.getElementById('test-result-message');
            const resultData = document.getElementById('test-result-data');

            testButton.addEventListener('click', async function() {
                
                testButton.disabled = true;
                testButton.textContent = 'Testando...';
                testButton.classList.add('opacity-75');
                
                try {
                    const response = await fetch('{{ route("openrouter.test") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    
                    const data = await response.json();
                    
                    resultDiv.classList.remove('hidden');
                    
                    if (data.success) {
                        resultMessage.className = 'bg-green-900/50 border border-green-600 text-green-300 px-4 py-3 rounded relative mb-4';
                        resultMessage.textContent = data.message;
                    } else {
                        resultMessage.className = 'bg-red-900/50 border border-red-600 text-red-300 px-4 py-3 rounded relative mb-4';
                        resultMessage.textContent = 'Erro: ' + data.message;
                    }
                    
                    if (data.data) {
                        resultData.textContent = JSON.stringify(data.data, null, 2);
                        resultData.classList.remove('hidden');
                    } else {
                        resultData.textContent = '';
                        resultData.classList.add('hidden');
                    }
                } catch (error) {
                    resultDiv.classList.remove('hidden');
                    resultMessage.className = 'bg-red-900/50 border border-red-600 text-red-300 px-4 py-3 rounded relative mb-4';
                    resultMessage.textContent = 'Erro ao executar o teste: ' + error.message;
                    resultData.textContent = '';
                    resultData.classList.add('hidden');
                } finally {
                    testButton.disabled = false;
                    testButton.textContent = 'Testar Conexão';
                    testButton.classList.remove('opacity-75');
                }
            });
        });
    </script>
</x-app-layout>
