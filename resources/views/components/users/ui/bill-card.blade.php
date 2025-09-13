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
        'unpaid' => ['label' => 'Belum lunas', 'classes' => 'bg-red-500 text-white border-red-100'],
        'paid' => ['label' => 'Lunas', 'classes' => 'bg-green-600 text-white border-emerald-200'],
        'installment' => ['label' => 'Menyicil', 'classes' => 'bg-orange-500 text-white border-orange-200'],
        'expired' => ['label' => 'Expired', 'classes' => 'bg-gray-100 text-gray-800 border-gray-200'],
    ];

    $s = $statusMap[$status] ?? $statusMap['unpaid'];

    if (is_numeric($amount)) {
        $amountFormatted = 'Rp ' . number_format($amount, 0, ',', '.');
    } else {
        $amountFormatted = $amount ?? '-';
    }
@endphp

<div class="w-full max-w-lg rounded-xl shadow-lg border p-3 bg-gray-50 ">
    <div>
        <div class="flex justify-between items-center">
            <h4 class="text-sm font-semibold text-emerald-900  leading-tight">
                {{ $title }}
            </h4>
            {{-- status badge --}}
            <small
                class="inline-flex items-center text-nowrap px-2 py-1 text-xs rounded-full border {{ $s['classes'] }}">
                {{ $s['label'] }}
            </small>
        </div>

        <div class="flex flex-col mb-4">
            @if ($subtitle)
                <small class="text-gray-600">{{ $subtitle }}</small>
            @endif

            @if ($period)
                <small>
                    Periode bayar hingga <span class="italic">{{ $period }}</span>
                </small>
            @endif

        </div>

        <div class="flex justify-between items-end gap-3">
            <p>
                <span class="font-semibold text-lg text-gray-800">{{ $amountFormatted }}</span>
            </p>
            {{-- tombol bayar --}}
            @if ($payUrl && !$disabled && $status === 'unpaid')
                <x-users.ui.user-button href="{{ $payUrl }}" role="button" size="sm" x-data="{ loading: false }"
                    @click="loading = true; setTimeout(() => loading = false, 2000)"
                    aria-label="Bayar {{ $title }}">
                    Bayar
                </x-users.ui.user-button>
            @elseif ($payUrl && !$disabled && $status === 'installment')
                <x-users.ui.user-button href="{{ $payUrl }}" role="button" size="sm" variant="outline"
                    x-data="{ loading: false }" @click="loading = true; setTimeout(() => loading = false, 2000)"
                    aria-label="Bayar Cicilan {{ $title }}">
                    Bayar Cicilan
                </x-users.ui.user-button>
            @elseif ($payUrl && !$disabled && $status === 'expired')
                <x-users.ui.user-button href="{{ $payUrl }}" role="button" size="sm" variant="warning"
                    x-data="{ loading: false }" @click="loading = true; setTimeout(() => loading = false, 2000)"
                    aria-label="Bayar Ulang {{ $title }}">
                    Bayar Ulang
                </x-users.ui.user-button>
            @else
                {{-- tombol disabled / sudah lunas --}}
                <x-users.ui.user-button type="button" variant="ghost" size="sm" disabled>
                    {{ $status === 'paid' ? 'Sudah Lunas' : 'Tidak Tersedia' }}
                </x-users.ui.user-button>
            @endif

        </div>


    </div>
</div>
