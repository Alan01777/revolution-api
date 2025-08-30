<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Grupos de Instâncias') }}
            </h2>
            <a href="{{ route('instance-groups.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                        clip-rule="evenodd" />
                </svg>
                Novo Grupo
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notificação de Sucesso -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Filtros e Busca -->
            <div class="mb-6 bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="search" class="block text-sm font-medium text-white mb-1">Buscar</label>
                        <div class="relative rounded-md shadow-sm">
                            <input type="text" name="search" id="search" placeholder="Nome ou descrição..."
                                class="focus:ring-whatsapp-500 focus:border-whatsapp-500 block w-full pl-10 sm:text-sm border-evolution-600 bg-evolution-700/50 text-white placeholder-gray-400 rounded-md">
                        </div>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-white mb-1">Status</label>
                        <select id="status" name="status"
                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-evolution-600 bg-evolution-700/50 text-white focus:outline-none focus:ring-whatsapp-500 focus:border-whatsapp-500 sm:text-sm rounded-md">
                            <option value="">Todos</option>
                            <option value="active">Ativo</option>
                            <option value="inactive">Inativo</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Lista de Grupos -->
            <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg overflow-hidden">
                @if ($groups->isEmpty())
                    <div class="flex flex-col items-center justify-center py-12">
                        <h3 class="mt-2 text-sm font-medium text-white text-center">Nenhum grupo encontrado</h3>
                        <p class="mt-1 text-sm text-gray-300 text-center">Crie seu primeiro grupo de instâncias para começar.</p>
                        <div class="mt-6 flex justify-center">
                            <a href="{{ route('instance-groups.create') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                Novo Grupo
                            </a>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <div class="overflow-x-auto w-full">
                            <table width="100%">
                                <thead class="bg-evolution-700/50">
                                    <tr>
                                        <th
                                            class="w-1/6 px-6 py-3 text-left align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Nome</th>
                                        <th
                                            class="w-2/6 px-6 py-3 text-left align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Descrição</th>
                                        <th
                                            class="w-1/6 px-6 py-3 text-center align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="w-1/6 px-6 py-3 text-left align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Criado em</th>
                                        <th
                                            class="w-1/6 px-6 py-3 text-center align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Instâncias</th>
                                        <th
                                            class="w-1/6 px-6 py-3 text-center align-middle text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Ações</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-evolution-800/30 divide-y divide-evolution-600">
                                    @foreach ($groups as $group)
                                        <tr class="hover:bg-evolution-700/30 transition-colors duration-150">
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-left text-sm font-medium text-white">
                                                {{ $group->name }}
                                            </td>
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-left text-sm text-gray-300 max-w-xs truncate">
                                                {{ $group->description ?? 'N/A' }}
                                            </td>
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-center">
                                                @if ($group->status === 'active')
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Ativo</span>
                                                @else
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inativo</span>
                                                @endif
                                            </td>
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-left text-sm text-gray-300">
                                                {{ $group->created_at->format('d/m/Y') }}
                                            </td>
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-center text-sm text-gray-300">
                                                {{ $group->instances->count() }}
                                            </td>
                                            <td align="center"
                                                class="px-6 py-3 whitespace-nowrap align-middle text-center text-sm font-medium">
                                                <div class="flex justify-center space-x-3">
                                                    <a href="{{ route('instance-groups.show', $group->id) }}"
                                                        class="text-whatsapp-400 hover:text-whatsapp-300" title="Detalhes">
                                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 20 20" fill="currentColor">
                                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                            <path fill-rule="evenodd"
                                                                d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('instance-groups.edit', $group->id) }}"
                                                        class="text-accent-400 hover:text-accent-300" title="Editar">
                                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 20 20" fill="currentColor">
                                                            <path
                                                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                        </svg>
                                                    </a>
                                                    <form action="{{ route('instance-groups.destroy', $group->id) }}"
                                                        method="POST" class="inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                                            title="Excluir"
                                                            onclick="return confirm('Tem certeza que deseja excluir este grupo?');">
                                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd"
                                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginação -->
                        @if (method_exists($groups, 'hasPages') && $groups->hasPages())
                            <div class="bg-evolution-800/30 px-4 py-3 border-t border-evolution-600 sm:px-6">
                                {{ $groups->links() }}
                            </div>
                        @endif
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Filtros
                const searchInput = document.getElementById('search');
                const statusSelect = document.getElementById('status');

                function applyFilters() {
                    const params = new URLSearchParams(window.location.search);

                    if (searchInput.value) {
                        params.set('search', searchInput.value);
                    } else {
                        params.delete('search');
                    }

                    if (statusSelect.value) {
                        params.set('status', statusSelect.value);
                    } else {
                        params.delete('status');
                    }

                    window.location.href = window.location.pathname + '?' + params.toString();
                }

                [searchInput, statusSelect].forEach(element => {
                    element.addEventListener('change', applyFilters);
                });

                // Preencher filtros com valores atuais da URL
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('search')) searchInput.value = urlParams.get('search');
                if (urlParams.has('status')) statusSelect.value = urlParams.get('status');
            });
        </script>
    @endpush
</x-app-layout>
