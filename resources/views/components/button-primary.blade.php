@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center font-medium rounded-lg focus:outline-none transition duration-150 ease-in-out';

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-3 text-base',
    ];

    $variants = [
        'primary' => 'bg-brand-500 text-white hover:bg-brand-600 shadow-theme-xs',
        'secondary' => 'bg-gray-100 text-gray-800 hover:bg-gray-200 shadow-theme-xs',
        'danger' => 'bg-error-500 text-white hover:bg-error-600 shadow-theme-xs',
        'success' => 'bg-success-500 text-white hover:bg-success-600 shadow-theme-xs',
        'outlined' =>
            'bg-gray-50 text-gray-700 border border-gray-300 dark:text-gray-100 shadow-theme-xs hover:bg-gray-200',
    ];

    $finalClass = "{$base} {$sizes[$size]} {$variants[$variant]}";
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => $finalClass]) }}>
    {{ $slot }}
</button>
