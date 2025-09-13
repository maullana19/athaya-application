@props([
    'nameService' => 'Nama Layanan',
    'status' => 'unpaid',
    'studentName' => 'Nama Siswa',
    'endDate' => now(),
    'amount' => 0,
    'paidAmount' => 0,
    'remainingAmount' => 0,
])

<div class="p-4 border rounded-2xl bg-gray-50 space-y-2">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h3 class="font-semibold text-gray-800">
            {{ $nameService }}
        </h3>
        <span
            class="px-3 py-1 text-xs font-medium rounded-full
                {{ $status === 'installment' ? 'bg-orange-500 text-gray-50' : '' }}
                {{ $status === 'unpaid' ? 'bg-red-100 text-red-700' : '' }}
                {{ $status === 'paid' ? 'bg-green-100 text-green-700' : '' }}">
            @if ($status === 'installment')
                Menyicil
            @elseif($status === 'unpaid')
                Belum Lunas
            @elseif($status === 'paid')
                Lunas
            @endif
        </span>
    </div>

    <!-- Info siswa -->
    <div class="text-sm text-gray-600">
        <p><strong>Siswa:</strong> {{ $studentName }}</p>
        <p><strong>Periode hingga:</strong> {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}</p>
    </div>

    <!-- Nominal -->
    <div class="grid grid-cols-3 gap-3 text-sm">
        <div class="p-2 bg-gray-100 rounded-lg text-center border">
            <p class="text-gray-500">Jumlah</p>
            <p class="font-bold text-gray-800">Rp {{ number_format($amount, 0, ',', '.') }}</p>
        </div>
        <div class="p-2 bg-green-50 rounded-lg text-center border">
            <p class="text-gray-500">Telah Dibayar</p>
            <p class="font-bold text-green-600">Rp {{ number_format($paidAmount, 0, ',', '.') }}</p>
        </div>
        <div class="p-2 bg-red-50 rounded-lg text-center border">
            <p class="text-gray-500">Sisa</p>
            <p class="font-bold text-red-600">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Footer -->
    <p class="text-xs text-gray-500 italic">
        *Silakan lanjutkan sisa pembayaran di menu Tagihan.
    </p>
</div>
