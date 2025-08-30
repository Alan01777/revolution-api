<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Criar Grupo de Instâncias') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 mt-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-evolution-800/50 border border-evolution-700 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:p-8 bg-evolution-800/30">
                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 bg-red-900/50 border-l-4 border-red-500 p-4 rounded-md">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-300">Ocorreram {{ $errors->count() }}
                                        {{ Str::plural('erro', $errors->count()) }} erro{{ $errors->count() > 1 ? 's' : '' }} ao enviar o formulário</h3>
                                    <div class="mt-2 text-sm text-red-300">
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('instance-groups.store') }}" class="space-y-6">
                        @csrf

                        <!-- Basic Information Card -->
                        <div class="bg-evolution-700/50 border border-evolution-600 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-white mb-4">Informações Básicas</h3>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <!-- Nome -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-white mb-1">Nome do
                                        Grupo *</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        required
                                        class="mt-1 block w-full rounded-md bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 shadow-sm focus:border-whatsapp-500 focus:ring-whatsapp-500">
                                </div>

                                <!-- Status -->
                                <div>
                                    <label for="status" class="block text-sm font-medium text-white mb-1">Status
                                        *</label>
                                    <select id="status" name="status" required
                                        class="mt-1 block w-full rounded-md bg-evolution-700/50 border-evolution-600 text-white shadow-sm focus:border-whatsapp-500 focus:ring-whatsapp-500">
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Ativo
                                        </option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                            Inativo</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Descrição -->
                            <div class="mt-4">
                                <label for="description"
                                    class="block text-sm font-medium text-white mb-1">Descrição</label>
                                <textarea id="description" name="description" rows="3"
                                    class="mt-1 block w-full rounded-md bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 shadow-sm focus:border-whatsapp-500 focus:ring-whatsapp-500">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- Evolution API Info -->
                        <div class="bg-blue-900/30 border border-blue-600 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-blue-300 mb-4">Configuração da Evolution API</h3>
                            <div class="flex items-start">
                                <svg class="flex-shrink-0 h-5 w-5 text-blue-300 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                                <div>
                                    <p class="text-sm text-blue-200">
                                        A conexão com a Evolution API é configurada globalmente através das variáveis de ambiente no arquivo <code class="bg-evolution-600 text-blue-200 px-1 rounded">.env</code>
                                    </p>
                                    <p class="text-sm text-blue-300 mt-2">
                                        Todas as instâncias e grupos compartilham a mesma configuração de API.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Instances Selection Card -->
                        <div class="bg-evolution-700/50 border border-evolution-600 p-6 rounded-lg">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-white">Instâncias Disponíveis</h3>
                                <div class="relative">
                                    <input type="text" id="instance-search" placeholder="Buscar instâncias..."
                                        class="pr-10 pl-4 py-2 text-sm bg-evolution-600 border border-evolution-500 text-white placeholder-gray-400 rounded-md focus:ring-whatsapp-500 focus:border-whatsapp-500 w-full">
                                </div>
                            </div>

                            <div class="mt-2 border border-evolution-600 rounded-lg p-4 max-h-96 overflow-y-auto bg-evolution-800/30 shadow-inner"
                                id="instances-container">
                                @if ($instances->isEmpty())
                                    <div class="text-center py-8 text-gray-400">
                                        <svg class="mx-auto h-12 w-12 text-gray-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-white">Nenhuma instância disponível
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-400">Não há instâncias cadastradas ou
                                            disponíveis para seleção.</p>
                                    </div>
                                @else
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
                                        id="instances-grid">
                                        @foreach ($instances as $instance)
                                            <div class="flex items-start instance-item bg-evolution-700/30 border border-evolution-600 p-4 rounded-md hover:border-whatsapp-500 transition-all duration-200 ease-in-out hover:shadow-md hover:transform hover:-translate-y-0.5 group"
                                                data-instance-name="{{ strtolower($instance->name) }}"
                                                data-instance-phone="{{ strtolower($instance->phone) }}">
                                                <input id="instance-{{ $instance->id }}" name="instances[]"
                                                    type="checkbox" value="{{ $instance->id }}"
                                                    {{ in_array($instance->id, old('instances', [])) ? 'checked' : '' }}
                                                    class="h-5 w-5 text-whatsapp-600 bg-evolution-600 focus:ring-whatsapp-500 border-evolution-500 rounded mt-1 group-hover:border-whatsapp-400 transition">
                                                <label for="instance-{{ $instance->id }}"
                                                    class="ml-3 flex-1 cursor-pointer">
                                                    <div
                                                        class="font-medium text-white group-hover:text-whatsapp-400 transition">
                                                        {{ $instance->name }}
                                                        @if ($instance->status === 'inactive')
                                                            <span
                                                                class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-900/50 text-yellow-300">Inativa</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-400 mt-1 flex items-center">
                                                        <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-500"
                                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                            fill="currentColor">
                                                            <path
                                                                d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                                        </svg>
                                                        {{ $instance->phone ?? 'N/A' }}
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-4">
                            <a href="{{ route('instance-groups.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-evolution-600 shadow-sm text-sm font-medium rounded-md text-gray-300 bg-evolution-700 hover:bg-evolution-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200 ease-in-out transform hover:-translate-y-0.5 active:translate-y-0">
                                <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Cancelar
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-whatsapp-600 text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0">
                                <svg class="-ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                Criar Grupo
                            </button>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Instance search functionality
                const searchInput = document.getElementById('instance-search');
                if (searchInput) {
                    searchInput.addEventListener('input', function(e) {
                        const searchTerm = e.target.value.toLowerCase();
                        const instanceItems = document.querySelectorAll('.instance-item');

                        instanceItems.forEach(item => {
                            const name = item.getAttribute('data-instance-name');
                            const phone = item.getAttribute('data-instance-phone');

                            if (name.includes(searchTerm) || phone.includes(searchTerm)) {
                                item.style.display = 'flex';
                            } else {
                                item.style.display = 'none';
                            }
                        });
                    });
                }

            });
        </script>
    @endpush
</x-app-layout>
