@props([
    'amount',
    'studentName',
    'transferDate',
    'proof' => null,
    'status' => 'pending',
    'billName' => null,
    'verifiedBy' => null,
])

@php
    $statusLabels = [
        'pending' => '⏳ Menunggu Verifikasi',
        'verified' => '✓ Terverifikasi',
        'rejected' => '❌ Ditolak',
    ];

    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-700',
        'verified' => 'bg-green-100 text-green-700',
        'rejected' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="flex items-start space-x-3 relative">
    {{-- Bullet Timeline --}}
    <div class="flex flex-col items-center">
        <div
            class="w-3 h-3 rounded-full border-2 border-white
            {{ $status === 'verified' ? 'bg-green-500' : ($status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
        </div>
        <div class="flex-1 w-px bg-gray-300"></div>
    </div>

    {{-- Card Content --}}
    <div class="flex-1 p-4 mb-4 border rounded-xl bg-white shadow-sm">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 text-sm">
                {{ $billName ?? 'Tagihan Tidak Diketahui' }}
            </h3>
            <span class="px-2 py-1 text-[11px] rounded-lg {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $statusLabels[$status] ?? ucfirst($status) }}
            </span>
        </div>

        <p class="text-xs text-gray-600 mt-1">Siswa: <strong>{{ $studentName }}</strong></p>
        <p class="text-xs">Jumlah: <strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong></p>
        <p class="text-xs text-gray-500">Transfer: {{ \Carbon\Carbon::parse($transferDate)->format('d M Y') }}</p>

        @if ($verifiedBy)
            <p class="text-xs text-gray-500">✔ Diverifikasi oleh: {{ $verifiedBy }}</p>
        @endif

        {{-- Bukti Transfer --}}
        @if ($proof)
            <div x-data="{ open: false }" class="mt-2">
                <img src="{{ $proof }}" alt="Bukti Transfer"
                    class="w-20 h-20 rounded-lg border cursor-pointer hover:opacity-80 transition" @click="open = true">

                <!-- Modal -->
                <div x-show="open" x-transition
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4"
                    @click.self="open = false">
                    <img src="{{ $proof }}" class="max-w-full max-h-full rounded-lg shadow-lg">
                </div>
            </div>
        @endif

        {{-- Pesan khusus kalau ditolak --}}
        @if ($status === 'rejected')
            <p class="text-red-600 text-xs mt-2">
                ❌ Bukti pembayaran ditolak. Silakan upload bukti kembali.
            </p>
        @endif
    </div>
</div>
