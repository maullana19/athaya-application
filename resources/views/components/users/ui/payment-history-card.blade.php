@props(['payment'])

@php
    $formattedAmount = 'Rp ' . number_format($payment->amount, 0, ',', '.');
    $transferDate = $payment->transfer_date->format('d M Y');
@endphp

<div x-data="{ open: false }" class=" bg-white p-2 space-y-3 transition duration-300">

    {{-- Header --}}

    <div class="flex justify-between items-start gap-1">
        <div>
            <h3 class="flex items-center gap-2 text-sm line-clamp-1 font-semibold text-gray-800">
                ID:{{ $payment->short_id }}
            </h3>
            <p class="text-sm text-gray-500">Tanggal: {{ $transferDate }}</p>
        </div>


        <x-users.ui.status-badge-payment :status="$payment->status" />
    </div>

    {{-- Nominal --}}
    <div class="flex items-center justify-between bg-gray-50 border rounded-lg p-4">
        <p class="text-sm text-gray-600 font-medium">Nominal Transfer</p>
        <p class="text-lg font-bold text-emerald-600">{{ $formattedAmount }}</p>
    </div>

    {{-- Toggle Detail --}}
    <button @click="open = !open" class="text-sm text-blue-700 hover:underline font-medium">
        <span x-show="!open" class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="size-5"
                viewBox="0 0 24 24">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="1.5">
                    <path d="M20.5 20.5L22 22m-7-4a3 3 0 1 0 6 0a3 3 0 0 0-6 0" />
                    <path
                        d="M20 12V5.749a.6.6 0 0 0-.176-.425l-3.148-3.148A.6.6 0 0 0 16.252 2H4.6a.6.6 0 0 0-.6.6v18.8a.6.6 0 0 0 .6.6H11" />
                    <path d="M16 2v3.4a.6.6 0 0 0 .6.6H20" />
                </g>
            </svg> Rincian pembayaran</span>
        <span x-show="open">Sembunyikan Rincian</span>
    </button>

    {{-- Rincian Layanan --}}
    <div x-show="open" x-transition class="pt-1">
        <ul class="list-disc">
            @foreach ($payment->bill->services as $service)
                <li class="flex justify-between items-center pb-1">
                    <span class="line-clamp-1">{{ $service->name_service }}</span>
                    <span class=" text-nowrap">
                        Rp {{ number_format($service->pivot->price, 0, ',', '.') }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Bukti Transfer --}}
    @if ($payment->proof)
        <div class="pt-2">
            <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank"
                class="inline-flex items-center text-sm text-blue-700 underline">
                <span><svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="square" stroke-width="2"
                            d="m20.506 12.313l-7.778 7.778a6 6 0 0 1-8.485-8.485l7.778-7.778a4 4 0 1 1 5.657 5.657L9.9 17.263a2 2 0 1 1-2.829-2.829l7.071-7.07" />
                    </svg></span> Lihat Bukti Transfer
            </a>
        </div>
    @endif

    @if ($payment->status === 'verified')
        <div class="pt-2 text-end">
            <a href="{{ route('user.payment.invoiceVerifiedPayment', $payment->id) }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-500 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                Download Invoice
            </a>
        </div>
    @endif

</div>
