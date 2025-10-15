@props(['status'])

@php
    $statusLabels = [
        'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-blue-500 text-white'],
        'verified' => ['label' => 'Diterima', 'class' => 'bg-green-500 text-white'],
        'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-500 text-white'],
    ];

    $badge = $statusLabels[$status] ?? [
        'label' => 'Status Tidak Dikenal',
        'class' => 'bg-gray-200 text-gray-600',
    ];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs text-nowrap {{ $badge['class'] }}">
    {{ $badge['label'] }}
</span>
