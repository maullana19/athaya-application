@extends('layouts.user')

@section('content-user')
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ $bill->service->name_service }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Konfirmasi pembayaran untuk {{ $bill->student->name_student }}
                </p>
            </div>

            <!-- Payment Details Card -->
            <div class="bg-white shadow-lg rounded-lg p-6">
                <div class="space-y-4">
                    <!-- Student Info -->
                    <div class="flex items-center space-x-3">
                        @if ($bill->student->images_src)
                            <img src="{{ $bill->student->images_src }}" alt="Student"
                                class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div
                                class="w-12 h-12 rounded-full bg-teal-500 text-white flex items-center justify-center font-bold text-lg">
                                {{ substr($bill->student->name_student, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $bill->student->name_student }}</h3>
                            <p class="text-sm text-gray-500">{{ $bill->student->class ?? 'Kelas tidak tersedia' }}</p>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    <!-- Payment Details -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-mono text-sm text-gray-800">{{ $orderId }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Tagihan:</span>
                            <span class="text-gray-800">Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                        </div>

                        @if ($bill->paid_amount > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Sudah Dibayar:</span>
                                <span class="text-green-600">Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between items-center text-lg font-semibold border-t pt-3">
                            <span class="text-gray-900">Yang Harus Dibayar:</span>
                            <span class="text-teal-600">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Payment Button -->
                    <div class="mt-6">
                        <button id="pay-button"
                            class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            Bayar Sekarang
                        </button>
                    </div>

                    <!-- Back Link -->
                    <div class="text-center">
                        <a href="{{ route('user.home.view') }}" class=" text-teal-600 hover:text-teal-500">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="flex-shrink-0 w-5 h-5 text-blue-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            Pembayaran Aman
                        </h3>
                        <p class="mt-1 text-sm text-blue-700">
                            Transaksi Anda dilindungi dan diproses melalui Midtrans yang terpercaya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Snap.js SANDBOX --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>


    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function() {
            // Disable button untuk prevent double click
            this.disabled = true;
            this.innerHTML =
                '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memproses...';

            // Trigger snap popup
            snap.pay('{{ $snapToken }}', {
                // Optional
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    window.location.href = '{{ route('payment.finish') }}';
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    window.location.href = '{{ route('payment.pending') }}';
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    window.location.href = '{{ route('payment.error') }}';
                },
                onClose: function() {
                    console.log('Customer closed the popup without finishing the payment');
                    // Re-enable button
                    document.getElementById('pay-button').disabled = false;
                    document.getElementById('pay-button').innerHTML =
                        '<svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>Bayar Sekarang';
                }
            });
        };
    </script>
@endsection
