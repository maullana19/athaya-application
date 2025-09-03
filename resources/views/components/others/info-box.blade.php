@props([
    'title' => 'Info Box',
    'value' => '0',
    'color' => 'blue',
])

@php
    $bgColor = match ($color) {
        'green' => 'bg-green-100 text-green-700',
        'red' => 'bg-red-100 text-red-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'blue' => 'bg-blue-100 text-blue-700',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<div class="flex items-center p-4 bg-white border border-gray-200 rounded-xl shadow-sm">
    <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg {{ $bgColor }}">
        {{-- Slot icon --}}
        {{ $icon ?? '' }}
    </div>
    <div class="ml-4">
        <div class="text-sm text-gray-500">{{ $title }}</div>
        <div class="text-lg font-semibold text-gray-800">{{ $value }}</div>
    </div>
</div>
