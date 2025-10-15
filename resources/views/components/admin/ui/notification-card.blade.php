@props([
    'icon' => 'bell',
    'title' => 'Notifikasi',
    'message' => '',
    'time' => null,
    'variant' => 'info', // info, success, warning, danger
])

@php
    $colors = [
        'info' => 'bg-gray-50 border text-gray-800',
        'success' => 'bg-emerald-100 text-emerald-700',
        'warning' => 'bg-yellow-100 text-yellow-700',
        'danger' => 'bg-red-100 text-red-700',
        'default' => 'bg-gray-50 text-gray-800',
    ];
@endphp

<div class="flex items-start gap-3 p-4 rounded-lg border shadow-sm {{ $colors[$variant] }}">
    {{-- Icon --}}
    <div class="mt-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
            <path fill="currentColor"
                d="m6.14 14.969l2.828 2.828a2 2 0 1 1-2.828-2.828m8.867 5.325l-.706.706L3 9.699l.706-.706l1.102.157c.754.108 1.689-.122 2.077-.51l3.885-3.884a5.993 5.993 0 0 1 8.475 8.475l-3.885 3.885c-.388.388-.618 1.323-.51 2.077z" />
        </svg>
    </div>

    {{-- Content --}}
    <div class="flex-1 space-y-1">
        <p class="font-semibold text-sm">{{ $title }}</p>
        <p class="text-sm">{{ $message }}</p>
        @if ($time)
            <p class="text-xs">{{ $time->diffForHumans() }}</p>
        @endif
    </div>
</div>
