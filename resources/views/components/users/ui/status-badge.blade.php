@props(['status'])

@php
    $statusLabels = [
        'unpaid' => 'Belum Dibayar',
        'paid' => 'Sudah Dibayar',
        'installment' => 'Cicilan Berjalan',
        'expired' => 'Kadaluarsa',
    ];
@endphp

<span
    class="text-xs px-3 py-1 rounded-full
    {{ $status === 'paid'
        ? 'bg-green-100 text-green-700'
        : ($status === 'installment'
            ? 'bg-yellow-100 text-yellow-700'
            : ($status === 'expired'
                ? 'bg-red-100 text-red-700'
                : 'bg-gray-100 text-gray-700')) }}">
    {{ $statusLabels[$status] ?? 'Status Tidak Dikenal' }}
</span>
