@props(['status'])

@php
    $statusLabels = [
        'unpaid' => ['label' => 'Belum Lunas', 'class' => 'bg-red-500 text-gray-50'],
        'installment' => ['label' => 'Menyicil', 'class' => 'bg-blue-500 text-white'],
        'paid' => ['label' => 'Lunas', 'class' => 'bg-green-500 text-white'],
        'expired' => ['label' => 'Expired', 'class' => 'bg-gray-500 text-white'],
    ];

    $badge = $statusLabels[$status] ?? [
        'label' => 'Status Tidak Dikenal',
        'class' => 'bg-gray-200 text-gray-600',
    ];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs text-nowrap {{ $badge['class'] }}">
    {{ $badge['label'] }}
</span>
