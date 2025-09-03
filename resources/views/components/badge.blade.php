@props([
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variantClass = match ($variant) {
        'primary' => 'bg-brand-500 text-white',
        'success' => 'bg-green-500 text-white',
        'danger' => 'bg-red-500 text-white',
        'warning' => 'bg-yellow-400 text-black',
        'info' => 'bg-blue-500 text-white',
        'gray' => 'bg-gray-500 text-white',
        default => 'bg-brand-500 text-white',
    };

    $sizeClass = match ($size) {
        'sm' => 'text-xs px-2 py-0.5',
        'md' => 'text-sm px-2.5 py-0.5',
        'lg' => 'text-base px-3 py-1',
        default => 'text-sm px-2.5 py-0.5',
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center gap-1 rounded-full font-medium $variantClass $sizeClass",
    ]) }}>
    {{ $slot }}
</span>
