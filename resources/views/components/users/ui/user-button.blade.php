@props([
    'href' => null, // Kalau isi, berarti pakai <a>
    'type' => 'button', // Default type kalau pakai <button>
    'variant' => 'primary', // Warna button
    'size' => 'md', // Ukuran button: sm, md, lg
])

@php
    $baseClasses =
        'inline-flex items-center tracking-wider rounded-xl font-semibold justify-center focus:outline-none focus:ring-2 focus:ring-offset-2 w-full sm:w-auto';

    $variants = [
        'primary' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500',
        'secondary' => 'bg-gray-100 text-gray-900 hover:bg-gray-300 focus:ring-gray-400',
        'danger' => 'bg-red-500 text-white hover:bg-red-700 focus:ring-red-500',
        'outline' => 'bg-gray-50 border text-gray-700 border-gray-300 focus:ring-gray-400 hover:bg-gray-100',
    ];

    $sizes = [
        'sm' => 'px-2.5 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-base',
        'lg' => 'px-6 py-3 text-lg',
    ];

    $classes =
        $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
