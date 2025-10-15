@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'iconOnly' => false,
    'rounded' => 'xl',
    'disabled' => false,
    'loading' => false,
])

@php
    $baseClasses =
        'inline-flex items-center justify-center tracking-wider focus:outline-none focus:ring-2 focus:ring-offset-2';

    $variants = [
        'primary' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500',
        'secondary' => 'bg-gray-100 text-gray-900 hover:bg-gray-300 focus:ring-gray-400',
        'danger' => 'bg-red-500 text-white hover:bg-red-700 focus:ring-red-500',
        'outline' => 'bg-gray-50 border text-gray-700 border-gray-300 focus:ring-gray-400 hover:bg-gray-100',
        'ghost' => 'bg-transparent text-emerald-600 hover:bg-gray-100 focus:ring-0',
    ];

    $sizes = [
        'sm' => $iconOnly ? 'p-2 text-sm' : 'px-3 py-1.5 text-sm',
        'md' => $iconOnly ? 'p-2.5 text-base' : 'px-4 py-2 text-base',
        'lg' => $iconOnly ? 'p-3 text-lg' : 'px-6 py-3 text-lg',
    ];

    $roundedClass = $rounded === 'full' ? 'rounded-full' : "rounded-{$rounded}";

    $disabledClass = $disabled || $loading ? 'opacity-50 cursor-not-allowed pointer-events-none' : '';

    $classes =
        $baseClasses .
        ' ' .
        $roundedClass .
        ' ' .
        ($variants[$variant] ?? $variants['primary']) .
        ' ' .
        ($sizes[$size] ?? $sizes['md']) .
        ' ' .
        $disabledClass;

    // flag awal, buat inline style agar sinkron dengan Blade prop
    $isLoading = $loading ? 'display: inline-flex;' : 'display: none;';
    $isNotLoading = $loading ? 'display: none;' : 'display: inline-flex;';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}
        aria-disabled="{{ $disabled || $loading }}" x-data="{ loading: {{ $loading ? 'true' : 'false' }} }">

        {{-- Normal content --}}
        <span x-show="!loading" style="{{ $isNotLoading }}">{{ $slot }}</span>

        {{-- Spinner --}}
        <span x-show="loading" style="{{ $isLoading }}">
            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
            </svg>
            Memproses...
        </span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}
        @if ($disabled || $loading) disabled aria-disabled="true" @endif x-data="{ loading: {{ $loading ? 'true' : 'false' }} }">

        {{-- Normal content --}}
        <span x-show="!loading" style="{{ $isNotLoading }}">{{ $slot }}</span>

        {{-- Spinner --}}
        <span x-show="loading" style="{{ $isLoading }}" class="flex gap-2 items-center cursor-not-allowed">
            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
            </svg>
            Loading...
        </span>
    </button>
@endif
