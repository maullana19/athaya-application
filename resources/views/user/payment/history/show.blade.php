@extends('layouts.user')

@section('content-user')
    <section class="px-3 py-4">
        {{-- Header --}}
        <div class="mb-8">
            <x-users.ui.navigation-detail titleCenter="Riwayat Transaksi" backUrl="{{ route('user.home.view') }}">
                <div class="flex flex-col space-y-5">
                    <a href="{{ route('user.payment.download', $historyPayment->id) }}"
                        class="text-emerald-600 font-medium hover:underline flex items-center gap-1">
                        ⬇ Download Bukti
                    </a>
                </div>
            </x-users.ui.navigation-detail>
        </div>

        {{-- Konten --}}
        <div class="flex flex-col items-center space-y-6">
            {{-- Bukti Transfer --}}
            <div x-data="{ open: false }" class="flex flex-col items-center space-y-2">
                {{-- Thumbnail --}}
                <div class="p-2 bg-white rounded-lg shadow cursor-pointer" @click="open = true">
                    <img src="{{ asset('storage/' . $historyPayment->proof) }}" alt="foto-bukti-transfer"
                        class="rounded-lg border object-cover shadow-md hover:opacity-80 transition" width="180"
                        height="180">
                </div>
                <p class="text-gray-600 text-sm font-medium">Bukti Transaksi</p>

                {{-- Modal --}}
                <div x-show="open" x-transition.opacity
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4"
                    @click.self="open = false">

                    <div class="relative max-w-3xl w-full">
                        {{-- Tombol close --}}
                        <x-users.ui.user-button class="absolute -right-3 -top-2" @click="open = false">
                            ✕
                        </x-users.ui.user-button>

                        {{-- Image besar --}}
                        <img src="{{ asset('storage/' . $historyPayment->proof) }}" alt="preview-bukti-transfer"
                            class="rounded-lg shadow-lg max-h-[80vh] w-auto mx-auto object-contain">
                    </div>
                </div>
            </div>


            {{-- Card Info --}}
            <div class="w-full bg-white rounded-2xl shadow-lg p-6 space-y-5">
                {{-- Nama Siswa --}}
                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-center rounded-xl py-3 shadow">
                    <h2 class="font-semibold text-lg tracking-wide">
                        {{ $historyPayment->bill->student->name_student }}
                    </h2>
                </div>

                {{-- Detail Transaksi --}}
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama Tagihan</span>
                        <span class="font-semibold text-gray-800">
                            {{ $historyPayment->bill->service->name_service }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Jumlah</span>
                        <span class="font-bold text-emerald-600">
                            Rp {{ number_format($historyPayment->amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Dikirim</span>
                        <span class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($historyPayment->transfer_date)->format('d M Y') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        @php
                            $statusClasses = match ($historyPayment->status) {
                                'verified' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <span>Status</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                            {{ ucfirst($historyPayment->status) }}
                        </span>

                    </div>
                </div>

                {{-- Note --}}
                <div class="pt-2 border-t">
                    <p class="text-xs text-center text-gray-500 italic">
                        Data riwayat pembayaran akan hilang otomatis dalam <span class="font-semibold">30 hari</span>.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
