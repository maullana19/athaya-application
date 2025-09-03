@props(['bills'])

<div class="space-y-4">
    @foreach ($bills as $bill)
        <div class="p-4 bg-white rounded-xl shadow-md">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        {{ $bill->service->name_service ?? 'Tagihan Siswa' }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        Total: Rp {{ number_format($bill->amount, 0, ',', '.') }} <br>
                        Sudah Dibayar: Rp {{ number_format($bill->paid_amount, 0, ',', '.') }} <br>
                        Sisa: <strong class="text-red-600">
                            Rp {{ number_format($bill->total_amount - $bill->paid_amount, 0, ',', '.') }}
                        </strong>
                    </p>
                </div>
                <span
                    class="px-2 py-1 text-xs rounded-full
                    {{ $bill->status === 'paid' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                    {{ $bill->status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                </span>
            </div>

            @if ($bill->status !== 'paid')
                <form action="{{ route('payment.partial.process', $bill->id) }}" method="GET" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nominal Bayar</label>
                        <input type="number" name="amount"
                            class="w-full mt-1 px-3 py-2 border rounded-lg focus:ring focus:ring-teal-300 focus:outline-none"
                            placeholder="Masukkan nominal cicilan" min="1000"
                            max="{{ $bill->amount - $bill->paid_amount }}" required>
                        @error('amount')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700 transition">
                        Bayar Sekarang
                    </button>
                </form>
            @else
                <div class="mt-3">
                    <button class="w-full bg-green-500 text-white py-2 rounded-lg" disabled>
                        ✓ Sudah Lunas
                    </button>
                </div>
            @endif
        </div>
    @endforeach
</div>
