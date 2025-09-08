@extends('layouts.user')

@section('content-user')
    <section class="px-1 py-1">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-8 w-full">
            <div>
                <x-users.ui.user-button size="sm" variant="secondary" href="{{ route('user.home.view') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m14 7l-5 5l5 5" />
                    </svg>
                </x-users.ui.user-button>
            </div>


            <h1 class="font-semibold text-xl">Detail Riwayat Transaksi</h1>

            <div x-data="{ open: false }" class="relative">
                <x-users.ui.user-button type="button" size="sm" variant="secondary" @click="open = !open">
                    ⋮
                </x-users.ui.user-button>

                <div x-show="open" x-transition.opacity
                    class="absolute right-0 mt-2 bg-white shadow-lg p-4 rounded-lg w-44 z-10">
                    <div class="flex flex-col space-y-2">
                        <a href="{{ route('user.payment.download', $historyPayment->id) }}">Download</a>
                        <a href="#" class="text-blue-500">Bantuan?</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Konten --}}
        <div class="flex flex-col items-center space-y-6">
            {{-- Bukti Transfer --}}
            <div class="flex flex-col items-center space-y-2">
                <img src="{{ asset('storage/' . $historyPayment->proof) }}" alt="foto-bukti-transfer"
                    class="rounded-lg border object-cover shadow" width="150" height="150">
                <p class="text-gray-700 text-sm">Bukti transaksi</p>
            </div>

            {{-- Card Info --}}
            <div class="w-full bg-white rounded-xl shadow p-6 space-y-4">
                <div class="bg-emerald-600 text-white text-center rounded-lg py-2">
                    <h2 class="font-semibold">{{ $historyPayment->bill->student->name_student }}</h2>
                </div>

                <div class="flex flex-col space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama Tagihan</span>
                        <span class="font-medium">{{ $historyPayment->bill->service->name_service }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-600">Jumlah</span>
                        <span class="font-medium">Rp {{ number_format($historyPayment->amount, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal Dikirim</span>
                        <span class="font-medium">
                            {{ \Carbon\Carbon::parse($historyPayment->transfer_date)->format('d-m-Y') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-600">Status</span>
                        <span class="font-medium capitalize">{{ $historyPayment->status }}</span>
                    </div>
                </div>

                <div>
                    <small class="text-gray-600 text-center">Data Riwayat Pembayaran akan hilang dalam 30 hari.</small>
                </div>
            </div>


        </div>
    </section>
@endsection
