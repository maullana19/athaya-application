@props(['title', 'value', 'color' => 'emerald', 'icon' => ''])

@php
    $textColor = match ($color) {
        'blue' => 'text-blue-600',
        'emerald' => 'text-emerald-600',
        'red' => 'text-red-600',
        default => 'text-gray-600',
    };

    $bgColor = match ($color) {
        'blue' => 'bg-blue-100',
        'emerald' => 'bg-emerald-100',
        'red' => 'bg-red-100',
        default => 'bg-gray-100',
    };
@endphp

<div class="bg-white border rounded-xl shadow-sm p-6 flex items-center justify-between hover:shadow-md transition">
    <div>
        <h3 class="text-sm text-gray-800 font-medium">{{ $title }}</h3>
        <p class="text-2xl font-bold {{ $textColor }} mt-1">{{ $value }}</p>
    </div>
    <div class="{{ $bgColor }} {{ $textColor }} p-3 rounded-full">
        {{ $icon }}
    </div>
</div>
