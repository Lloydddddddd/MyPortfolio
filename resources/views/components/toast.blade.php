@props(['type' => 'success'])

@php
    $colors = [
        'success' => 'bg-green-500',
        'error'   => 'bg-red-500',
        'info'    => 'bg-blue-500',
    ];

    $icons = [
        'success' => '<path d="M5 13l4 4L19 7" />', // checkmark
        'error'   => '<path d="M6 18L18 6M6 6l12 12" />', // X
        'info'    => '<path d="M13 16h-1v-4h-1m1-4h.01" />', // info circle
    ];
@endphp

<div 
    x-data="{ show: true }" 
    x-show="show" 
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-2"
    x-init="setTimeout(() => show = false, 3000)"
    class="fixed top-5 right-5 {{ $colors[$type] }} text-white px-4 py-2 rounded shadow-lg flex items-center gap-2"
>
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        {!! $icons[$type] !!}
    </svg>
    <span>{{ $slot }}</span>
</div>