<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Histórico de Mensagens') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg overflow-hidden">
                <div class="p-6 bg-evolution-800/30 border-b border-evolution-600">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Filtros -->
                    <div class="mb-6 bg-evolution-700/50 p-4 rounded-lg border border-evolution-600">
                        <form method="GET" action="{{ route('messages.index') }}" class="flex flex-wrap items-end gap-4">
                            <div class="w-full md:w-auto">
                                <label for="status" class="block text-sm font-medium text-white mb-1">Status</label>
                                <select name="status" id="status" class="rounded-md border-evolution-600 bg-evolution-700/50 text-white shadow-sm focus:border-whatsapp-500 focus:ring focus:ring-whatsapp-200 focus:ring-opacity-50">
                                    <option value="">Todos</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Enviado</option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Entregue</option>
                                    <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Lido</option>
                                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Falhou</option>
                                </select>
                            </div>
                            
                            <div class="w-full md:w-auto">
                                <label for="instance" class="block text-sm font-medium text-white mb-1">Instância</label>
                                <select name="instance" id="instance" class="rounded-md border-evolution-600 bg-evolution-700/50 text-white shadow-sm focus:border-whatsapp-500 focus:ring focus:ring-whatsapp-200 focus:ring-opacity-50">
                                    <option value="">Todas</option>
                                    @foreach ($instances as $instance)
                                        <option value="{{ $instance->id }}" {{ request('instance') == $instance->id ? 'selected' : '' }}>
                                            {{ $instance->name }} ({{ $instance->phone }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="w-full md:w-auto">
                                <label for="date" class="block text-sm font-medium text-white mb-1">Data</label>
                                <input type="date" name="date" id="date" value="{{ request('date') }}" 
                                    class="rounded-md border-evolution-600 bg-evolution-700/50 text-white shadow-sm focus:border-whatsapp-500 focus:ring focus:ring-whatsapp-200 focus:ring-opacity-50">
                            </div>
                            
                            <div class="w-full md:w-auto">
                                <button type="submit" class="px-4 py-2 bg-whatsapp-600 text-white rounded-md hover:bg-whatsapp-700">
                                    Filtrar
                                </button>
                                <a href="{{ route('messages.index') }}" class="ml-2 px-4 py-2 bg-evolution-600 text-white rounded-md hover:bg-evolution-500">
                                    Limpar
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Estatísticas rápidas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="text-xl font-bold text-blue-700">{{ $stats['total'] }}</div>
                            <div class="text-sm text-blue-600">Total de mensagens</div>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="text-xl font-bold text-green-700">{{ $stats['sent'] }}</div>
                            <div class="text-sm text-green-600">Mensagens enviadas</div>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <div class="text-xl font-bold text-yellow-700">{{ $stats['pending'] }}</div>
                            <div class="text-sm text-yellow-600">Mensagens pendentes</div>
                        </div>
                        
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <div class="text-xl font-bold text-red-700">{{ $stats['failed'] }}</div>
                            <div class="text-sm text-red-600">Mensagens falhas</div>
                        </div>
                    </div>

                    <!-- Lista de mensagens -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-evolution-700/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Instância</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Destinatário</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Conteúdo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-evolution-800/30 divide-y divide-evolution-600">
                                @forelse ($messages as $message)
                                    <tr class="hover:bg-evolution-700/30 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $message->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            <div class="text-sm font-medium text-white">{{ $message->instance->name ?? 'N/A' }}</div>
                                            <div class="text-sm text-gray-300">{{ $message->instance->phone ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $message->recipient_phone }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-300 max-w-xs truncate">{{ $message->content }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            @switch($message->status)
                                                @case('pending')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Pendente
                                                    </span>
                                                    @break
                                                @case('sent')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                        Enviada
                                                    </span>
                                                    @break
                                                @case('delivered')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Entregue
                                                    </span>
                                                    @break
                                                @case('read')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                                        Lida
                                                    </span>
                                                    @break
                                                @case('failed')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Falha
                                                    </span>
                                                    @break
                                                @default
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                        {{ $message->status }}
                                                    </span>
                                            @endswitch
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $message->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-3">
                                                <a href="{{ route('messages.show', $message->id) }}" class="text-whatsapp-400 hover:text-whatsapp-300">Detalhes</a>
                                                
                                                @if ($message->status === 'pending' || $message->status === 'failed')
                                                    <form method="POST" action="{{ route('messages.retry', $message->id) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-accent-400 hover:text-accent-300">Retentar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-300">
                                            Nenhuma mensagem encontrada.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Paginação -->
                    <div class="mt-4">
                        {{ $messages->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
