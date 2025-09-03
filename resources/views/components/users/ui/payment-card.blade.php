@props([
    'title' => 'Nama Pembayaran',
    'subtitle' => 'Subtitle',
    'status' => 'unpaid',
    'period' => null,
    'amount' => null,
    'payUrl' => null,
    'disabled' => false,
])

@php
    // status => badge classes & label
    $statusMap = [
        'unpaid' => ['label' => 'Belum lunas', 'classes' => 'bg-sky-100 text-sky-800 border-sky-200'],
        'paid' => ['label' => 'Lunas', 'classes' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'installment' => ['label' => 'Menyicil', 'classes' => 'bg-orange-100 text-orange-800 border-orange-200'],
        'expired' => ['label' => 'Expired', 'classes' => 'bg-gray-100 text-gray-800 border-gray-200'],
    ];

    $s = $statusMap[$status] ?? $statusMap['unpaid'];

    if (is_numeric($amount)) {
        $amountFormatted = 'Rp ' . number_format($amount, 0, ',', '.');
    } else {
        $amountFormatted = $amount ?? '-';
    }
@endphp

<div class="w-full max-w-md rounded-xl border p-4 bg-white shadow">
    <div class="flex items-start justify-between gap-3">
        <div class="flex-1 min-w-0 ">
            <h4 class="text-sm sm:text-base font-semibold text-gray-900  leading-tight">
                {{ $title }}
            </h4>

            @if ($subtitle)
                <p class="text-xs mt-1">{{ $subtitle }}</p>
            @endif

            @if ($period)
                <p class="mt-1 text-xs ">
                    Hingga : <span>{{ $period }}</span>
                </p>
            @endif

            <p class="mt-3 text-sm ">
                Nominal: <span class="font-semibold text-green-700">{{ $amountFormatted }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-4 justify-between">
            {{-- status badge --}}
            <span class="inline-flex items-center px-2 py-1 text-xs rounded-full border {{ $s['classes'] }}">
                {{ $s['label'] }}
            </span>

            {{-- tombol bayar --}}
            @if ($payUrl && !$disabled && in_array($status, ['unpaid', 'installment', 'expired']))
                <x-users.ui.user-button href="{{ $payUrl }}" role="button" size="sm"
                    aria-label="Bayar {{ $title }}">
                    Bayar
                </x-users.ui.user-button>
            @else
                {{-- tombol disabled / sudah lunas --}}
                <x-users.ui.user-button type="button" variant="secondary" size="sm" disabled aria-disabled="true">
                    {{ $status === 'paid' ? 'Sudah Lunas' : 'Tidak Tersedia' }}
                </x-users.ui.user-button>
            @endif
        </div>
    </div>
</div>
