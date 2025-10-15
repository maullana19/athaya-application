@extends('layouts.user')

@section('title', 'Riwayat Transaksi')

@section('content-user')
    <section class="max-w-lg mx-auto">
        {{-- Navigasi --}}
        <div class="mb-6">
            <x-users.ui.navigation-detail titleCenter="Riwayat Transaksi" backUrl="{{ route('user.home.view') }}">
                <div class="flex items-center justify-center gap-4">
                    <div x-data="{ open: false }">
                        <button @click="open = true" class="text-sm text-blue-600 font-medium hover:underline">
                            Bantuan
                        </button>

                        {{-- Modal Bantuan --}}
                        <div x-show="open" x-transition.opacity
                            class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4"
                            @click.self="open = false">
                            <div class="relative max-w-md w-full bg-white rounded-xl shadow-lg p-6">
                                <x-users.ui.user-button class="absolute -right-3 -top-2"
                                    @click="open = false">✕</x-users.ui.user-button>
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    Jika mengalami kendala dalam proses pembayaran, silakan hubungi <span
                                        class="font-semibold">Paud Athaya</span> untuk bantuan lebih lanjut.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-users.ui.navigation-detail>
        </div>


        {{-- Bukti Transfer --}}
        <div x-data="{ open: false }" class="flex flex-col items-center gap-2 mb-6">
            <div class="cursor-pointer" @click="open = true">
                <img src="{{ !empty($historyPayment->proof) ? asset('storage/' . $historyPayment->proof) : asset('images/no-images.jpg') }}"
                    onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';" alt="foto-bukti-transfer"
                    class="rounded-lg border object-cover shadow-md hover:opacity-80 transition w-40 h-40">
            </div>
            <p class="text-gray-600 text-sm font-medium">Bukti Transaksi</p>

            {{-- Modal Preview --}}
            <div x-show="open" x-transition.opacity
                class="fixed inset-0 bg-black/70 flex items-center justify-center z-[999] p-4" @click.self="open = false">
                <div class="relative max-w-lg w-full">
                    <x-users.ui.user-button variant="danger" class="absolute -right-3 -top-2"
                        @click="open = false">✕</x-users.ui.user-button>
                    <img src="{{ !empty($historyPayment->proof) ? asset('storage/' . $historyPayment->proof) : asset('images/no-images.jpg') }}"
                        alt="preview-bukti-transfer" class="rounded-lg shadow-lg max-h-[90vh] w-auto mx-auto object-contain"
                        onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';">
                </div>
            </div>
        </div>

        {{-- Detail Pembayaran --}}
        <div class="bg-white border rounded-lg shadow-sm divide-y text-sm mb-6">
            <div class="p-6">
                <p class="font-semibold text-gray-600">Rincian Pembayaran</p>
                @foreach ($historyPayment->bill->services as $service)
                    <div class="flex justify-between items-center space-y-2">
                        <span>{{ $service->name_service }}</span>
                        <span>Rp {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="p-6 space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Jumlah Transfer</span>
                    <span class="font-bold text-emerald-600">
                        Rp {{ number_format($historyPayment->amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-600">Tanggal Dikirim</span>
                    <span class="text-gray-800 font-medium">
                        {{ \Carbon\Carbon::parse($historyPayment->transfer_date)->format('d/m/Y') }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Status</span>
                    <x-users.ui.status-badge-payment :status="$historyPayment->status" />
                </div>
            </div>
        </div>

        {{-- Footer Info --}}
        <div class="text-center text-gray-500 text-xs px-4 py-3">
            <p>*Silakan refresh halaman atau cek koneksi internet jika status pembayaran belum berubah.</p>
        </div>
    </section>
@endsection
