<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Cards de Estatísticas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total de Instâncias -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-whatsapp-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-300 truncate">Instâncias Ativas</dt>
                                    <dd class="text-lg font-medium text-white">{{ $stats['active_instances'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total de Grupos -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-accent-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-300 truncate">Grupos Ativos</dt>
                                    <dd class="text-lg font-medium text-white">{{ $stats['active_groups'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mensagens Hoje -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-300 truncate">Mensagens Hoje</dt>
                                    <dd class="text-lg font-medium text-white">{{ $stats['messages_today'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jobs na Fila -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-300 truncate">Jobs Pendentes</dt>
                                    <dd class="text-lg font-medium text-white">{{ $stats['pending_jobs'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção Principal -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Atividade Recente -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-evolution-600">
                        <h3 class="text-lg font-medium text-white">Atividade Recente</h3>
                    </div>
                    <div class="p-6">
                        <div class="flow-root">
                            <ul class="-mb-8">
                                @forelse($recent_activity ?? [] as $activity)
                                    <li>
                                        <div class="relative pb-8">
                                            <div class="relative flex space-x-3">
                                                <div class="flex-shrink-0">
                                                    <div class="h-8 w-8 rounded-full bg-whatsapp-500 flex items-center justify-center">
                                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div>
                                                        <p class="text-sm text-white">{{ $activity['message'] }}</p>
                                                        <p class="text-xs text-gray-400">{{ $activity['time'] }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-center py-8">
                                        <p class="text-gray-400">Nenhuma atividade recente</p>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Ações Rápidas -->
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-evolution-600">
                        <h3 class="text-lg font-medium text-white">Ações Rápidas</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-4">
                            <a href="{{ route('instances.create') }}" class="flex items-center p-4 bg-evolution-700/50 hover:bg-evolution-700/70 rounded-lg border border-evolution-600 transition-colors">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-whatsapp-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-white">Nova Instância</p>
                                    <p class="text-xs text-gray-400">Adicionar nova instância WhatsApp</p>
                                </div>
                            </a>

                            <a href="{{ route('instance-groups.create') }}" class="flex items-center p-4 bg-evolution-700/50 hover:bg-evolution-700/70 rounded-lg border border-evolution-600 transition-colors">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-accent-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-white">Novo Grupo</p>
                                    <p class="text-xs text-gray-400">Criar grupo de instâncias</p>
                                </div>
                            </a>

                            <a href="{{ route('instances.import') }}" class="flex items-center p-4 bg-evolution-700/50 hover:bg-evolution-700/70 rounded-lg border border-evolution-600 transition-colors">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-white">Importar Evolution</p>
                                    <p class="text-xs text-gray-400">Importar instâncias da Evolution API</p>
                                </div>
                            </a>

                            <a href="{{ route('openrouter.config') }}" class="flex items-center p-4 bg-evolution-700/50 hover:bg-evolution-700/70 rounded-lg border border-evolution-600 transition-colors">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-white">Configurar OpenRouter</p>
                                    <p class="text-xs text-gray-400">Configurar IA para mensagens</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status do Sistema -->
            <div class="mt-8">
                <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 overflow-hidden shadow-lg rounded-lg">
                    <div class="px-6 py-4 border-b border-evolution-600">
                        <h3 class="text-lg font-medium text-white">Status do Sistema</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-sm font-medium text-white">Evolution API</span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Conectado</p>
                            </div>
                            <div class="text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-sm font-medium text-white">OpenRouter</span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Configurado</p>
                            </div>
                            <div class="text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-sm font-medium text-white">Queue Worker</span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Ativo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
