@props([
    'status' => 'unpaid',
])

@php
    $badge = [
        'unpaid' => ['text' => 'Belum Bayar', 'class' => 'bg-red-500 '],
        'partial' => ['text' => 'Cicil', 'class' => 'bg-yellow-400 '],
        'paid' => ['text' => 'Lunas', 'class' => 'bg-green-500 '],
    ];

    $class = $badge[$status]['class'] ?? 'bg-gray-500 text-white';
    $text = $badge[$status]['text'] ?? ucfirst($status);
@endphp

<span
    class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-sm font-medium {{ $class }}">
    {{ $text }}
</span>
