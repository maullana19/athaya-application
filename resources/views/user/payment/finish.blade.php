@extends('layouts.user')

@section('content-user')
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full">
            <div class="bg-white shadow-lg rounded-lg p-8 text-center">
                @if ($type === 'success')
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-green-600 mb-2">Pembayaran Berhasil!</h2>
                @elseif($type === 'warning')
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z">
                            </path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-yellow-600 mb-2">Pembayaran Pending</h2>
                @else
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-red-600 mb-2">Pembayaran Gagal</h2>
                @endif

                <div class="mt-4 text-sm text-gray-600">
                    <p><strong>Order ID:</strong> {{ $orderId ?? '-' }}</p>
                    <p><strong>Status:</strong> {{ $status ?? '-' }}</p>
                </div>

                <p class="text-gray-600 mb-6">{{ $message }}</p>

                <a href="{{ route('dashboard') }}"
                    class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-6 rounded-lg">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection
