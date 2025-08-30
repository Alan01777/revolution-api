@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-whatsapp-500 text-sm font-medium leading-5 text-white focus:outline-none focus:border-whatsapp-400 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-evolution-200 hover:text-white hover:border-whatsapp-600/50 focus:outline-none focus:text-white focus:border-whatsapp-600/50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
