@props([
    'payments' => [],
    'pagination' => true,
])

<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4">
    <h2 class="text-lg font-semibold text-gray-800 mb-3">Pembayaran Terakhir</h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Nominal</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $payment['nama'] }}</td>
                        <td class="px-4 py-2">{{ $payment['tanggal'] }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($payment['nominal'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            @if ($payment['status'] === 'Lunas')
                                <span class="text-green-600 font-semibold">Lunas</span>
                            @else
                                <span class="text-yellow-600 font-semibold">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ $payment['url'] ?? '#' }}"
                                class="text-blue-600 hover:underline text-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-4">Belum ada pembayaran</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($pagination)
        <div class="mt-4 flex justify-end">
            <nav class="inline-flex -space-x-px text-sm">
                <a href="#" class="px-3 py-2 border border-gray-300 rounded-l-lg bg-white hover:bg-gray-100">«</a>
                <a href="#" class="px-3 py-2 border border-gray-300 bg-white hover:bg-gray-100">1</a>
                <a href="#" class="px-3 py-2 border border-gray-300 bg-white hover:bg-gray-100">2</a>
                <a href="#" class="px-3 py-2 border border-gray-300 bg-white hover:bg-gray-100">3</a>
                <a href="#" class="px-3 py-2 border border-gray-300 rounded-r-lg bg-white hover:bg-gray-100">»</a>
            </nav>
        </div>
    @endif
</div>
