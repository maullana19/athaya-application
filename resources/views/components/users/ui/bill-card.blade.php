@props(['bill'])

@php
    $lastPart = substr(strrchr($bill->id, '-'), 1);
    $formattedId = 'BPA-' . strtoupper($lastPart);
@endphp

<div class="bg-white border rounded-2xl shadow-md p-5 hover:shadow-lg transition duration-300">

    {{-- Header --}}
    <div class="flex justify-between items-start gap-2">
        <div>
            <h2 class="font-bold  line-clamp-1">{{ $formattedId }}</h2>
            <p class="text-xs text-gray-500">Dibuat: {{ $bill->created_at->format('d M Y') }}</p>
        </div>
        <x-users.ui.status-badge-bill :status="$bill->status" />
    </div>

    <hr class="my-3">

    {{-- Periode & Jatuh Tempo --}}
    <div class="grid grid-cols-2 gap-2 text-sm ">
        <div>
            <p class="flex items-center gap-1 text-gray-600">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24">
                        <g fill="none">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="1.5"
                                d="M14 22h-4c-3.771 0-5.657 0-6.828-1.172S2 17.771 2 14v-2c0-3.771 0-5.657 1.172-6.828S6.229 4 10 4h4c3.771 0 5.657 0 6.828 1.172S22 8.229 22 12v2c0 3.771 0 5.657-1.172 6.828c-.653.654-1.528.943-2.828 1.07M7 4V2.5M17 4V2.5M21.5 9H10.75M2 9h3.875" />
                            <path fill="currentColor"
                                d="M18 17a1 1 0 1 1-2 0a1 1 0 0 1 2 0m0-4a1 1 0 1 1-2 0a1 1 0 0 1 2 0m-5 4a1 1 0 1 1-2 0a1 1 0 0 1 2 0m0-4a1 1 0 1 1-2 0a1 1 0 0 1 2 0m-5 4a1 1 0 1 1-2 0a1 1 0 0 1 2 0m0-4a1 1 0 1 1-2 0a1 1 0 0 1 2 0" />
                        </g>
                    </svg>
                </span>
                Periode :
            </p>
            <p class="font-semibold">
                {{ $bill->start_date->format('d M Y') }} S/d {{ $bill->end_date->format('d M Y') }}
            </p>

        </div>
        <div>
            <p class="flex items-center gap-1 text-gray-600">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 30 30">
                        <path fill="currentColor"
                            d="M3.74 14.47c0-2.04.51-3.93 1.52-5.66s2.38-3.1 4.11-4.11s3.61-1.51 5.64-1.51c1.52 0 2.98.3 4.37.89s2.58 1.4 3.59 2.4s1.81 2.2 2.4 3.6s.89 2.85.89 4.39c0 1.52-.3 2.98-.89 4.37s-1.4 2.59-2.4 3.59s-2.2 1.8-3.59 2.39s-2.84.89-4.37.89s-3-.3-4.39-.89s-2.59-1.4-3.6-2.4s-1.8-2.2-2.4-3.58s-.88-2.84-.88-4.37m2.48 0c0 2.37.86 4.43 2.59 6.18c1.73 1.73 3.79 2.59 6.2 2.59c1.58 0 3.05-.39 4.39-1.18s2.42-1.85 3.21-3.2s1.19-2.81 1.19-4.39s-.4-3.05-1.19-4.4s-1.86-2.42-3.21-3.21s-2.81-1.18-4.39-1.18s-3.05.39-4.39 1.18S8.2 8.72 7.4 10.07s-1.18 2.82-1.18 4.4m3.29-.01c0-.23.08-.43.24-.59s.36-.24.59-.24h3.79V7.81c0-.23.08-.43.24-.59s.36-.24.59-.24s.43.08.59.24s.24.36.24.59v6.67c0 .23-.08.43-.24.59s-.36.24-.59.24c-.1 0-.16 0-.19-.01h-4.44c-.23 0-.43-.08-.59-.25a.88.88 0 0 1-.23-.59" />
                    </svg>
                </span>
                Jatuh Tempo :
            </p>
            <p class="font-semibold">
                {{ $bill->end_date->format('d M Y') ?? '-' }}
            </p>

        </div>
    </div>

    <hr class="my-3">

    {{-- Rincian Layanan --}}
    <div class="mb-5">
        <p class="flex items-center gap-1 text-sm  text-gray-600 mb-2">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M11 15h6v2h-6zM9 7H7v2h2zm2 6h6v-2h-6zm0-4h6V7h-6zm-2 2H7v2h2zm12-6v14c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2V5c0-1.1.9-2 2-2h14c1.1 0 2 .9 2 2m-2 0H5v14h14zM9 15H7v2h2z" />
                </svg>
            </span>
            Rincian tagihan
        </p>
        <ul class="space-y-3 text-sm list-disc ">
            @foreach ($bill->services as $service)
                <li class="flex justify-between gap-2 items-center">
                    <span class="line-clamp-1 font-medium">{{ $service->name_service }}</span>
                    <span class="font-semibold  text-nowrap">Rp
                        {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Total Tagihan --}}
    <div class="bg-gray-50 flex items-center justify-between gap-2">
        <p class="text-sm text-gray-600">Total Tagihan</p>
        <p class="font-bold">Rp {{ number_format($bill->amount, 0, ',', '.') }}</p>
    </div>

    <hr class="my-3">

    @if ($bill->status === 'installment')
        <div>
            <div class="mb-2">
                <p class="flex items-center gap-1 text-sm text-gray-600">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M11 15h6v2h-6zM9 7H7v2h2zm2 6h6v-2h-6zm0-4h6V7h-6zm-2 2H7v2h2zm12-6v14c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2V5c0-1.1.9-2 2-2h14c1.1 0 2 .9 2 2m-2 0H5v14h14zM9 15H7v2h2z" />
                        </svg>
                    </span>
                    Rincian cicilan
                </p>
            </div>

            <div class="">
                <div class="flex items-center justify-between gap-2">
                    <p class=" text-sm">Terbayar</p>
                    <p class="font-bold text-green-700">Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-sm">Sisa tagihan</p>
                    <p class="font-bold text-red-700">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <hr class="my-3">
    @endif



    {{-- Tombol Aksi --}}
    <div class="flex justify-end items-center ">
        @if ($bill->status === 'paid')
            <span class="text-green-600 text-sm ">Tagihan sudah lunas</span>
        @elseif ($bill->status === 'expired')
            <span class="text-gray-600 text-sm ">Tagihan kadaluarsa</span>
        @elseif ($bill->manualPayments()->where('status', 'pending')->exists())
            <span class="text-blue-600 text-sm ">Menunggu verifikasi</span>
        @elseif ($bill->status === 'unpaid' || $bill->status === 'installment')
            <x-users.ui.user-button size="sm" href="{{ route('user.payment.form', ['bill' => $bill->id]) }}"
                variant="primary">
                Bayar Sekarang
            </x-users.ui.user-button>
        @else
            <span class="text-gray-600 font-semibold text-sm">Status tidak diketahui</span>
        @endif
    </div>

</div>
