<x-app-layout x-data="{ createModal: true, editModal: false, deleteModal: false, editItem: null, deleteItem: null }">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Instâncias') }}
            </h2>
            <div class="flex justify-end space-x-3">
                <a href="{{ route('instances.import') }}"
                    class="inline-flex items-center px-4 py-2 border border-evolution-600 text-sm font-medium rounded-md shadow-sm text-evolution-200 bg-evolution-800/50 hover:bg-evolution-700/70 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                    Importar da Evolution API
                </a>
                <a href="{{ route('instances.create') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                            clip-rule="evenodd" />
                    </svg>
                    {{ __('Nova Instância') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mb-6 bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="search" class="block text-sm font-medium text-white mb-1">Buscar</label>
                        <div class="relative rounded-md shadow-sm">
                            <input type="text" name="search" id="search" placeholder="Nome ou telefone..."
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
                    <div class="flex items-end mt-4">
                        <button type="button"
                            class="inline-flex items-center px-4 py-2 border border-evolution-600 shadow-sm text-sm font-medium rounded-md text-white bg-evolution-700/50 hover:bg-evolution-600/70 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500">
                            Aplicar Filtros
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg overflow-hidden">
                @if ($instances->isEmpty())
                    <div class="flex flex-col items-center justify-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-white text-center">Nenhuma instância encontrada</h3>
                        <p class="mt-1 text-sm text-gray-300 text-center">Crie sua primeira instância para começar.</p>
                        <div class="mt-6 flex justify-center">
                            <a href="{{ route('instances.create') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                Nova Instância
                            </a>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-evolution-700/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Telefone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Temperature</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Próximo Envio</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-evolution-800/30 divide-y divide-evolution-600">
                                @foreach ($instances as $instance)
                                    <tr class="hover:bg-evolution-700/30 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                            {{ $instance->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $instance->phone }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            @if($instance->status === 'active')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Ativo
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Inativo
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $instance->temperature }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            {{ $instance->next_send_at ? $instance->next_send_at->format('d/m/Y H:i') : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-3">
                                                <a href="{{ route('instances.edit', $instance->id) }}"
                                                    class="text-accent-400 hover:text-accent-300" title="Editar">
                                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path
                                                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                    </svg>
                                                </a>
                                                <form action="{{ route('instances.destroy', $instance->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Tem certeza que deseja excluir esta instância?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-300"
                                                        title="Excluir">
                                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd"
                                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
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

                    @if (method_exists($instances, 'hasPages') && $instances->hasPages())
                        <div class="bg-evolution-800/30 px-4 py-3 border-t border-evolution-600 sm:px-6">
                            {{ $instances->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div x-show="deleteModal" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.away="deleteModal = false" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="transform scale-95 opacity-0"
                x-transition:enter-end="transform scale-100 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="transform scale-100 opacity-100"
                x-transition:leave-end="transform scale-95 opacity-0"
                class="bg-white p-6 rounded-lg max-w-md mx-4 shadow-2xl border border-gray-200">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="text-xl font-semibold text-white">Confirmar Exclusão</h3>
                    <button type="button" @click="deleteModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-red-50 p-4 rounded-md mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                Tem certeza que deseja excluir esta instância? Esta ação não pode ser desfeita.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t pt-4 space-x-2">
                    <button type="button" @click="deleteModal = false"
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-md mr-2 hover:bg-gray-100 transition-colors">
                        Cancelar
                    </button>

                    <form x-show="deleteItem" :action="`/instances/${deleteItem}`" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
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
