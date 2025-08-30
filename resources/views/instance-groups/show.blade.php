<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Detalhes do Grupo de Instâncias') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex justify-between">
                <h2 class="text-xl font-semibold text-white">{{ $group->name }}</h2>
                <div class="flex space-x-2">
                    <a href="{{ route('instance-groups.edit', $group->id) }}" class="px-4 py-2 bg-whatsapp-600 text-white rounded-md hover:bg-whatsapp-700">
                        Editar
                    </a>
                    <a href="{{ route('instance-groups.index') }}" class="px-4 py-2 bg-evolution-600 text-white rounded-md hover:bg-evolution-500">
                        Voltar
                    </a>
                </div>
            </div>

            <!-- Group Details Card -->
            <div class="bg-evolution-800/50 border border-evolution-700 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-evolution-800/30 border-b border-evolution-600">
                    <h3 class="text-lg font-medium text-white mb-4">Informações do Grupo</h3>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                        <div class="col-span-1">
                            <dt class="text-sm font-medium text-gray-400">Nome</dt>
                            <dd class="mt-1 text-sm text-gray-300">{{ $group->name }}</dd>
                        </div>
                        <div class="col-span-1">
                            <dt class="text-sm font-medium text-gray-400">Status</dt>
                            <dd class="mt-1 text-sm text-gray-300">
                                @if($group->status === 'active')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                        Ativo
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900/50 text-red-300">
                                        Inativo
                                    </span>
                                @endif
                            </dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-sm font-medium text-gray-400">Descrição</dt>
                            <dd class="mt-1 text-sm text-gray-300">{{ $group->description ?? 'Nenhuma descrição' }}</dd>
                        </div>
                        <div class="col-span-1">
                            <dt class="text-sm font-medium text-gray-400">Conexão API</dt>
                            <dd class="mt-1 text-sm text-gray-300">{{ $group->apiConnection->name ?? 'N/A' }}</dd>
                        </div>
                        <div class="col-span-1">
                            <dt class="text-sm font-medium text-gray-400">Criado em</dt>
                            <dd class="mt-1 text-sm text-gray-300">{{ $group->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Instances Card -->
            <div class="bg-evolution-800/50 border border-evolution-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-evolution-800/30 border-b border-evolution-600">
                    <h3 class="text-lg font-medium text-white mb-4">Instâncias no Grupo ({{ $group->instances->count() }})</h3>
                    
                    @if($group->instances->isEmpty())
                        <p class="text-gray-400">Nenhuma instância associada a este grupo.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-evolution-800/30">
                                <thead class="bg-evolution-700/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Telefone</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-evolution-600">
                                    @foreach($group->instances as $instance)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                                {{ $instance->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                                {{ $instance->phone }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                                @if($instance->status === 'active')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-300">
                                                        Ativo
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900/50 text-red-300">
                                                        Inativo
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
