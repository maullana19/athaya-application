@props([
    'variant' => 'primary',
    'size' => 'md',
    'loading' => false,
    'type' => 'button',
])

@php
    $variantClasses = [
        'primary' => 'bg-blue-600 text-white hover:opacity-75 focus-visible:outline-blue-600',
        'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300 focus-visible:outline-gray-400',
        'success' => 'bg-green-600 text-white hover:opacity-75 focus-visible:outline-green-600',
        'danger' => 'bg-red-600 text-white hover:opacity-75 focus-visible:outline-red-600',
        'outline' =>
            'bg-transparent text-gray-800 border border-gray-400 hover:bg-gray-100 focus-visible:outline-gray-400',
    ];

    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $baseClasses = 'whitespace-nowrap rounded border px-4 py-2 font-medium tracking-wide transition text-center
                    focus-visible:outline-2 focus-visible:outline-offset-2
                    active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed';

    $loadingClasses = $loading ? 'opacity-75 cursor-not-allowed' : '';
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $sizeClasses[$size] . ' ' . $loadingClasses]) }}
    @if ($loading) disabled @endif>
    @if ($loading)
        <span
            class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-current border-r-transparent align-[-0.125em] motion-reduce:animate-[spin_1.5s_linear_infinite]"></span>
    @else
        {{ $slot }}
    @endif
</button>
