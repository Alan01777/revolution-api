<!-- Evolution API Info -->
<div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <h4 class="text-sm font-medium text-blue-800 mb-2">Configuração da Evolution API</h4>
    <p class="text-sm text-blue-700">
        A conexão com a Evolution API é configurada globalmente através das variáveis de ambiente 
        <code class="bg-blue-100 px-1 rounded">EVOLUTION_API_ENDPOINT</code> e 
        <code class="bg-blue-100 px-1 rounded">EVOLUTION_API_KEY</code> no arquivo .env
    </p>
</div>

<!-- Name -->
<div class="mb-4">
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $instance->name ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<!-- Phone -->
<div class="mb-4">
    <x-input-label for="phone" :value="__('Phone')" />
    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $instance->phone ?? '')" />
    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
</div>
