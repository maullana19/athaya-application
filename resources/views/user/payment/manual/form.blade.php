@extends('layouts.user')

@section('content-user')
    <div class="max-w-md mx-auto p-6 bg-white shadow-lg rounded-2xl border">
        <h2 class="text-xl text-center font-semibold mb-4 text-gray-800">Upload Bukti Pembayaran</h2>

        {{-- Info Siswa & Tagihan --}}
        <div class="mb-4">
            <p class="text-sm text-gray-600">Siswa:</p>
            <p class="font-bold text-gray-900">{{ $bill->student->name_student }}</p>
        </div>
        <div class="mb-4">
            <p class="text-sm text-gray-600">Nama Pembayaran:</p>
            <p class="font-bold text-gray-900">{{ $bill->service->name_service }}</p>
        </div>
        <div class="mb-4">
            <p class="text-sm text-gray-600">Jumlah Tagihan:</p>
            <p class="font-bold text-gray-900 text-lg">Rp {{ number_format($bill->amount, 0, ',', '.') }}</p>
        </div>

        {{-- Daftar Rekening Tujuan --}}
        <div class="mb-6">
            <p class="text-sm text-gray-600 mb-2">Silahkan transfer ke nomor rekening tertera berikut:</p>

            <div>
                @foreach ($bankAccounts as $bank)
                    <div
                        class="space-y-3 bg-gradient-to-r from-green-100 uppercase to-emerald-300 border rounded-xl shadow p-4">
                        <p class=" text-lg text-gray-800">{{ $bank->bank_name }}</p>
                        <p class="text-gray-900 font-semibold">
                            {{ $bank->account_number }}
                        </p>
                        <p class="text-sm text-gray-700">
                            a.n <span class="font-medium">{{ $bank->account_name }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('user.payment.store', $bill->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf

            {{-- Hidden fields --}}
            <input type="hidden" name="bill_id" value="{{ $bill->id }}">
            <input type="hidden" name="amount" value="{{ $bill->amount }}">
            <input type="hidden" name="transfer_date" value="{{ now()->toDateTimeString() }}">
            <input type="hidden" name="sender_name" value="{{ auth()->user()->name ?? 'Anonim' }}">

            {{-- Upload Proof --}}
            <div>
                <label for="proof" class="block font-medium text-gray-700 mb-2">Silahkan Upload Bukti Transfer</label>

                <div class="flex items-center justify-center w-full">
                    <label for="proof"
                        class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6h.1a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-sm text-gray-600"><span class="font-semibold">Ketuk disini untuk upload</span>
                                atau drag
                                & drop</p>
                            <p class="text-xs text-gray-500">Ketentuan : PNG, JPG, JPEG (max 2MB)</p>
                        </div>
                        <input id="proof" type="file" name="proof" class="hidden" accept="image/*,.pdf" required />
                    </label>
                </div>

                @error('proof')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror

                {{-- Preview --}}
                <div id="preview-container" class="mt-3 hidden">
                    <p class="text-sm text-gray-600 mb-3">Preview</p>
                    <img id="preview-image" class="w-55 h-55 object-cover rounded-lg shadow" />
                    <p id="preview-file" class="text-sm text-gray-600"></p>
                </div>

                <div>
                    <small class="text-gray-500">*Pastikan gambar yang diupload hanya berupa resi transfer bank
                        anda.</small>
                </div>
            </div>

            {{-- Submit --}}
            @if ($lastPayments && $lastPayments->status == 'pending')
                <p class="text-yellow-600 text-sm mt-2 text-center">Bukti sedang menunggu verifikasi admin, mohon menunggu
                    dan cek berkala dimenu riwayat pembayaran.</p>
                <br>
                <x-users.ui.user-button href="{{ route('user.home.view') }}">
                    Kembali
                </x-users.ui.user-button>
            @elseif ($lastPayments && $lastPayments->status == 'verified')
                <p class="text-green-600 text-sm mt-2 text-center">Pembayaran sudah diverifikasi.</p>
            @else
                <x-users.ui.user-button type="submit">
                    Kirim Bukti Pembayaran
                </x-users.ui.user-button>
            @endif


        </form>
    </div>

    {{-- Preview Script --}}
    <script>
        document.getElementById('proof').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');
            const previewFile = document.getElementById('preview-file');

            if (file) {
                previewContainer.classList.remove('hidden');

                if (file.type.startsWith('image/')) {
                    previewImage.src = URL.createObjectURL(file);
                    previewImage.classList.remove('hidden');
                    previewFile.textContent = '';
                } else {
                    previewImage.classList.add('hidden');
                    previewFile.textContent = `File: ${file.name}`;
                }
            } else {
                previewContainer.classList.add('hidden');
            }
        });
    </script>
@endsection
