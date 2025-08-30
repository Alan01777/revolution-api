@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-whatsapp-500 text-start text-base font-medium text-white bg-whatsapp-500/20 focus:outline-none focus:text-white focus:bg-whatsapp-500/30 focus:border-whatsapp-400 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-evolution-200 hover:text-white hover:bg-evolution-700/50 hover:border-whatsapp-600/50 focus:outline-none focus:text-white focus:bg-evolution-700/50 focus:border-whatsapp-600/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
