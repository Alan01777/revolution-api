<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Importar Instâncias da Evolution API') }}
            </h2>
            <a href="{{ route('instances.index') }}"
                class="inline-flex items-center px-4 py-2 border border-evolution-600 rounded-md shadow-sm text-sm font-medium text-evolution-200 bg-evolution-800/50 hover:bg-evolution-700/70 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Voltar
            </a>
        </div>
    </x-slot>

    <div class="py-6" x-data="instanceImporter()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Evolution API Info -->
            <div class="mb-6 bg-whatsapp-500/10 border border-whatsapp-500/30 rounded-lg p-4 backdrop-blur-sm">
                <h3 class="text-lg font-medium text-whatsapp-400 mb-2">Como funciona</h3>
                <p class="text-sm text-evolution-200">
                    Esta ferramenta busca todas as instâncias disponíveis na sua Evolution API e permite importá-las automaticamente para o EvoHeater. 
                    Os dados são preenchidos automaticamente com base nas informações da API.
                </p>
            </div>

            <!-- Loading State -->
            <div x-show="loading" class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg p-6 text-center">
                <div class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-whatsapp-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-evolution-200">Buscando instâncias da Evolution API...</span>
                </div>
            </div>

            <!-- Error State -->
            <div x-show="error" class="mb-6 bg-red-500/10 border border-red-500/30 backdrop-blur-sm p-4 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L10 10.414l1.707-1.707a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-300">Erro ao buscar instâncias</h3>
                        <p class="text-sm text-red-200 mt-1" x-text="errorMessage"></p>
                    </div>
                </div>
            </div>

            <!-- Success State -->
            <div x-show="importSuccess" class="mb-6 bg-whatsapp-500/10 border border-whatsapp-500/30 backdrop-blur-sm p-4 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-whatsapp-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-whatsapp-300">Importação concluída!</h3>
                        <div class="text-sm text-evolution-200 mt-1">
                            <p x-show="importResult.imported.length > 0">
                                <span x-text="importResult.imported.length"></span> instância(s) importada(s) com sucesso
                            </p>
                            <p x-show="importResult.skipped.length > 0">
                                <span x-text="importResult.skipped.length"></span> instância(s) já existiam
                            </p>
                            <p x-show="importResult.errors.length > 0" class="text-red-300">
                                <span x-text="importResult.errors.length"></span> erro(s) durante a importação
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instances List -->
            <div x-show="instances.length > 0 && !loading" class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-white">
                            Instâncias Disponíveis (<span x-text="instances.length"></span>)
                        </h3>
                        <div class="flex space-x-3">
                            <button @click="selectAll()" 
                                class="inline-flex items-center px-3 py-2 border border-evolution-600 shadow-sm text-sm leading-4 font-medium rounded-md text-evolution-200 bg-evolution-700/50 hover:bg-evolution-600/70 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                                Selecionar Todas
                            </button>
                            <button @click="deselectAll()" 
                                class="inline-flex items-center px-3 py-2 border border-evolution-600 shadow-sm text-sm leading-4 font-medium rounded-md text-evolution-200 bg-evolution-700/50 hover:bg-evolution-600/70 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                                Desmarcar Todas
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        <template x-for="instance in instances" :key="instance.id">
                            <div class="border border-evolution-600 rounded-lg p-4 hover:border-whatsapp-500/50 transition-colors backdrop-blur-sm"
                                :class="{ 'border-whatsapp-500 bg-whatsapp-500/10': selectedInstances.includes(instance.id) }">
                                <div class="flex items-start">
                                    <input type="checkbox" 
                                        :value="instance.id"
                                        x-model="selectedInstances"
                                        class="h-4 w-4 text-whatsapp-500 focus:ring-whatsapp-500 border-evolution-600 rounded mt-1 bg-evolution-700">
                                    <div class="ml-3 flex-1">
                                        <div class="flex items-center">
                                            <h4 class="text-sm font-medium text-white" x-text="instance.name"></h4>
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                :class="instance.connectionStatus === 'open' ? 'bg-whatsapp-500/20 text-whatsapp-300 border border-whatsapp-500/30' : 'bg-red-500/20 text-red-300 border border-red-500/30'"
                                                x-text="instance.connectionStatus === 'open' ? 'Conectado' : 'Desconectado'">
                                            </span>
                                        </div>
                                        <p class="text-sm text-evolution-200 mt-1" x-text="instance.profileName || 'Sem nome do perfil'"></p>
                                        <p class="text-sm text-evolution-300" x-text="getPhoneNumber(instance) || 'Sem telefone'"></p>
                                        <p class="text-xs text-evolution-400 mt-2" x-text="instance.integration"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-evolution-700">
                        <p class="text-sm text-evolution-200">
                            <span x-text="selectedInstances.length"></span> de <span x-text="instances.length"></span> selecionadas
                        </p>
                        <button @click="importSelected()" 
                            :disabled="selectedInstances.length === 0 || importing"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                            <svg x-show="importing" class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-show="!importing">Importar Selecionadas</span>
                            <span x-show="importing">Importando...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div x-show="instances.length === 0 && !loading && !error" class="bg-evolution-800/50 backdrop-blur-sm border border-evolution-700 shadow-lg sm:rounded-lg">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-evolution-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-white">Nenhuma instância encontrada</h3>
                    <p class="mt-1 text-sm text-evolution-200">Não foram encontradas instâncias na Evolution API.</p>
                    <div class="mt-6">
                        <button @click="fetchInstances()" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-whatsapp-600 hover:bg-whatsapp-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-whatsapp-500 transition-all duration-200">
                            Tentar Novamente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function instanceImporter() {
            return {
                loading: true,
                error: false,
                errorMessage: '',
                instances: [],
                selectedInstances: [],
                importing: false,
                importSuccess: false,
                importResult: {
                    imported: [],
                    skipped: [],
                    errors: []
                },

                init() {
                    this.fetchInstances();
                },

                async fetchInstances() {
                    this.loading = true;
                    this.error = false;
                    this.importSuccess = false;

                    try {
                        const response = await fetch('/evolution-instances/fetch', {
                            method: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.instances = data.instances;
                        } else {
                            this.error = true;
                            this.errorMessage = 'Falha ao buscar instâncias da Evolution API';
                        }
                    } catch (err) {
                        this.error = true;
                        this.errorMessage = 'Erro de conexão: ' + err.message;
                    } finally {
                        this.loading = false;
                    }
                },

                async importSelected() {
                    if (this.selectedInstances.length === 0) return;

                    this.importing = true;
                    this.importSuccess = false;

                    try {
                        const response = await fetch('/evolution-instances', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                instances: this.selectedInstances
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.importResult = data;
                            this.importSuccess = true;
                            this.selectedInstances = [];
                            
                            // Refresh instances list
                            setTimeout(() => {
                                this.fetchInstances();
                            }, 2000);
                        } else {
                            this.error = true;
                            this.errorMessage = 'Falha ao importar instâncias';
                        }
                    } catch (err) {
                        this.error = true;
                        this.errorMessage = 'Erro ao importar: ' + err.message;
                    } finally {
                        this.importing = false;
                    }
                },

                selectAll() {
                    this.selectedInstances = this.instances.map(instance => instance.id);
                },

                deselectAll() {
                    this.selectedInstances = [];
                },

                getPhoneNumber(instance) {
                    if (instance.number) return instance.number;
                    if (instance.ownerJid) {
                        const parts = instance.ownerJid.split('@');
                        return parts[0];
                    }
                    return null;
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
