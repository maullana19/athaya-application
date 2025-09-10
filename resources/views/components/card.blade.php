@props([
    'title' => 'Title Card',
    'value' => '0',
    'subtitle' => false,
    'variant' => 'default', // default, info, warning, danger
])

@php
    $variantClasses = [
        'default' => 'bg-white border border-gray-200 dark:border-gray-800 dark:bg-white/[0.03]',
        'info' => 'bg-brand-500 text-white',
        'warning' => 'bg-warning-500 text-white',
        'danger' => 'bg-error-500 text-white',
    ];
@endphp

<div class="rounded-2xl p-5 md:p-6 {{ $variantClasses[$variant] ?? $variantClasses['default'] }}">
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100/50 dark:bg-gray-800/50">
        @isset($icon)
            {{ $icon }}
        @endisset
    </div>

    <div class="mt-3 flex items-end justify-between">
        <div>
            <h1 class="text-theme-xl text-gray-500 dark:text-gray-400">{{ $title }}</h1>
            <h4 class="mt-2 text-title-xs font-semibold dark:text-white">
                {{ $value }}
            </h4>
        </div>

        @if ($subtitle)
            <span
                class="flex items-center gap-1 rounded-full bg-success-50 py-0.5 pl-2 pr-2.5 text-sm font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                {{ $subtitle }}
            </span>
        @endif
    </div>
</div>
