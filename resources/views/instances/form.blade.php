<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ isset($instance) ? __('Edit Instance') : __('Create Instance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-evolution-800/50 border border-evolution-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white">
                    <form method="POST" action="{{ isset($instance) ? route('instances.update', $instance) : route('instances.store') }}">
                        @csrf
                        @if (isset($instance))
                            @method('PUT')
                        @endif

                        <!-- Name -->
                        <div class="mt-4">
                            <x-input-label for="name" :value="__('Name')" class="text-white" />
                            <x-text-input id="name" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="text" name="name" :value="old('name', $instance->name ?? '')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div class="mt-4">
                            <x-input-label for="phone" :value="__('Phone')" class="text-white" />
                            <x-text-input id="phone" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="text" name="phone" :value="old('phone', $instance->phone ?? '')" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <!-- Scheduling Window -->
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="initial_schedule" :value="__('Initial Schedule (HH:mm)')" class="text-white" />
                                <x-text-input id="initial_schedule" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="time" name="initial_schedule" :value="old('initial_schedule', $instance->initial_schedule ?? '07:00')" />
                                <x-input-error :messages="$errors->get('initial_schedule')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="final_schedule" :value="__('Final Schedule (HH:mm)')" class="text-white" />
                                <x-text-input id="final_schedule" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="time" name="final_schedule" :value="old('final_schedule', $instance->final_schedule ?? '22:00')" />
                                <x-input-error :messages="$errors->get('final_schedule')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="timezone" :value="__('Timezone')" class="text-white" />
                                <x-text-input id="timezone" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="text" name="timezone" placeholder="e.g. America/Sao_Paulo" :value="old('timezone', $instance->timezone ?? 'UTC')" />
                                <x-input-error :messages="$errors->get('timezone')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Allowed Days (bitmask as checkboxes) -->
                        <div class="mt-4">
                            <x-input-label :value="__('Allowed Days')" class="text-white" />
                            @php
                                $days = [
                                    1 => __('Mon'),
                                    2 => __('Tue'),
                                    4 => __('Wed'),
                                    8 => __('Thu'),
                                    16 => __('Fri'),
                                    32 => __('Sat'),
                                    64 => __('Sun'),
                                ];
                                $allowed = old('allowed_days');
                                if (!is_array($allowed)) {
                                    $mask = old('allowed_days', $instance->allowed_days ?? 127);
                                    $allowed = [];
                                    foreach ($days as $bit => $label) {
                                        if (($mask & $bit) === $bit) $allowed[] = $bit;
                                    }
                                }
                            @endphp
                            <div class="flex flex-wrap gap-3 mt-2">
                                @foreach ($days as $bit => $label)
                                    <label class="inline-flex items-center gap-2">
                                        <input type="checkbox" name="allowed_days[]" value="{{ $bit }}" class="rounded border-evolution-600 text-whatsapp-600 bg-evolution-700/50 shadow-sm focus:ring-whatsapp-500" {{ in_array($bit, $allowed ?? []) ? 'checked' : '' }}>
                                        <span class="text-sm text-gray-300">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('allowed_days')" class="mt-2" />
                        </div>

                        <!-- Throttling -->
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="min_interval_seconds" :value="__('Min Interval (sec)')" class="text-white" />
                                <x-text-input id="min_interval_seconds" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="number" min="0" max="86400" name="min_interval_seconds" :value="old('min_interval_seconds', $instance->min_interval_seconds ?? 60)" />
                                <x-input-error :messages="$errors->get('min_interval_seconds')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="max_messages_per_day" :value="__('Max per Day')" class="text-white" />
                                <x-text-input id="max_messages_per_day" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="number" min="0" max="50000" name="max_messages_per_day" :value="old('max_messages_per_day', $instance->max_messages_per_day ?? 200)" />
                                <x-input-error :messages="$errors->get('max_messages_per_day')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="jitter_seconds" :value="__('Jitter (sec)')" class="text-white" />
                                <x-text-input id="jitter_seconds" class="block mt-1 w-full bg-evolution-700/50 border-evolution-600 text-white placeholder-gray-400 focus:border-whatsapp-500 focus:ring-whatsapp-500" type="number" min="0" max="3600" name="jitter_seconds" :value="old('jitter_seconds', $instance->jitter_seconds ?? 30)" />
                                <x-input-error :messages="$errors->get('jitter_seconds')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4 space-x-3">
                            <a href="{{ route('instances.index') }}" class="text-sm text-gray-400 hover:text-gray-200">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button class="ml-3">
                                {{ isset($instance) ? __('Update') : __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
