<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Detalhes da Mensagem') }}
            </h2>
            <a href="{{ route('messages.index') }}" class="px-4 py-2 bg-evolution-600 text-white rounded-md hover:bg-evolution-500">
                Voltar para lista
            </a>
        </div>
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

                    <!-- Status da mensagem -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-lg font-medium text-white">Mensagem ID: {{ $message->id }}</h3>
                            <p class="text-sm text-gray-300">Criada em: {{ $message->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                        <div>
                            @switch($message->status)
                                @case('pending')
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-900/50 text-yellow-300">
                                        Pendente
                                    </span>
                                    @break
                                @case('sent')
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-900/50 text-white">
                                        Enviada em {{ $message->sent_at ? $message->sent_at->format('d/m/Y H:i:s') : 'N/A' }}
                                    </span>
                                    @break
                                @case('delivered')
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                        Entregue em {{ $message->delivered_at ? $message->delivered_at->format('d/m/Y H:i:s') : 'N/A' }}
                                    </span>
                                    @break
                                @case('read')
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-indigo-900/50 text-indigo-300">
                                        Lida em {{ $message->read_at ? $message->read_at->format('d/m/Y H:i:s') : 'N/A' }}
                                    </span>
                                    @break
                                @case('failed')
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-900/50 text-red-300">
                                        Falha
                                    </span>
                                    @break
                                @default
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-gray-700 text-gray-300">
                                        {{ $message->status }}
                                    </span>
                            @endswitch
                        </div>
                    </div>
                    
                    <!-- Informações da mensagem -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Coluna da esquerda -->
                        <div>
                            <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg mb-4">
                                <h4 class="font-medium text-white mb-2">Dados da Instância</h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <div>
                                        <span class="text-gray-400 text-sm">Nome:</span>
                                        <span class="block font-medium text-gray-300">{{ $message->instance->name ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 text-sm">Telefone:</span>
                                        <span class="block font-medium text-gray-300">{{ $message->instance->phone ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 text-sm">Status:</span>
                                        <span class="block font-medium text-gray-300">{{ $message->instance->status ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg">
                                <h4 class="font-medium text-white mb-2">Destinatário</h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <div>
                                        <span class="text-gray-400 text-sm">Número:</span>
                                        <span class="block font-medium text-gray-300">{{ $message->recipient_phone }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Coluna da direita -->
                        <div>
                            <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg">
                                <h4 class="font-medium text-white mb-2">Detalhes da Geração</h4>
                                <div class="grid grid-cols-1 gap-2">
                                    <div>
                                        <span class="text-gray-400 text-sm">Modelo utilizado:</span>
                                        <span class="block font-medium text-gray-300">{{ $message->model_used ?? 'Texto local' }}</span>
                                    </div>
                                    @if($message->error_message)
                                    <div>
                                        <span class="text-gray-400 text-sm">Erro:</span>
                                        <span class="block font-medium text-red-400">{{ $message->error_message }}</span>
                                    </div>
                                    @endif
                                    @if($message->metadata)
                                    <div>
                                        <span class="text-gray-400 text-sm">Metadados:</span>
                                        <code class="block text-xs bg-evolution-600 text-gray-300 p-2 rounded mt-1 overflow-x-auto">
                                            {{ json_encode($message->metadata, JSON_PRETTY_PRINT) }}
                                        </code>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Conteúdo da mensagem -->
                    <div class="mb-6">
                        <h4 class="font-medium text-white mb-2">Conteúdo da Mensagem</h4>
                        <div class="bg-blue-900/30 border border-blue-600 p-4 rounded-lg border-l-4 border-blue-500 whitespace-pre-wrap text-gray-300">
                            {{ $message->content }}
                        </div>
                    </div>
                    
                    @if($message->generation_prompt)
                    <!-- Prompt utilizado -->
                    <div class="mb-6">
                        <h4 class="font-medium text-white mb-2">Prompt de Geração</h4>
                        <div class="bg-evolution-700/50 border border-evolution-600 p-4 rounded-lg whitespace-pre-wrap text-sm text-gray-300">
                            {{ $message->generation_prompt }}
                        </div>
                    </div>
                    @endif
                    
                    <!-- Botões de ação -->
                    <div class="flex justify-end space-x-3 mt-6">
                        @if ($message->status === 'pending' || $message->status === 'failed')
                            <form method="POST" action="{{ route('messages.retry', $message->id) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-whatsapp-600 text-white rounded-md hover:bg-whatsapp-700">
                                    Reenviar Mensagem
                                </button>
                            </form>
                        @endif
                        
                        <form method="POST" action="{{ route('messages.delete', $message->id) }}" onsubmit="return confirm('Tem certeza que deseja excluir esta mensagem?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                Excluir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
