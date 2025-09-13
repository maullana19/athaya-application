@extends('layouts.user')

@section('content-user')
    <div class="py-8">
        <x-users.ui.navigation-detail titleCenter="Formulir Pembayaran" backUrl="{{ route('user.home.view') }}">
            <div class="flex flex-col space-y-5">
                <a href="#" class="text-emerald-600 font-medium hover:underline flex items-center gap-1">
                    Bantuan
                </a>
            </div>
        </x-users.ui.navigation-detail>
    </div>

    <div class="max-w-md mx-auto p-6 bg-white shadow-lg rounded-2xl border mb-6">
        <h2 class="text-xl text-center font-semibold mb-4 text-gray-800">Form Pembayaran</h2>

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
        <div class="mb-4">
            <p class="text-sm text-gray-600">Periode bayar hingga:</p>
            <p class="font-bold text-gray-900 text-lg italic"> {{ \Carbon\Carbon::parse($bill->end_date)->format('d M Y') }}
            </p>

        </div>
        @if ($bill->status == 'installment')
            <div class=" border-t py-2">
                <div class="mb-4">
                    <p class="text-sm text-gray-600">Pembayaran:</p>
                    <p class="font-bold text-gray-800 text-lg">
                        {{ $bill->status === 'installment' ? 'Menyicil' : 'installments' }}</p>
                </div>
                <div class="mb-4">
                    <p class="text-sm text-gray-600">Terbayar:</p>
                    <p class="font-bold text-green-700 text-lg">
                        Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}
                    </p>
                </div>
                <div class="mb-4">
                    <p class="text-sm text-gray-600">Tanggal bayar terakhir:</p>
                    <p class="font-bold text-lg italic">
                        {{ \Carbon\Carbon::parse($bill->updated_at)->format('d M Y') }}
                    </p>
                </div>
                <div class="mb-4">
                    <p class="text-sm text-gray-600">Sisa Tagihan:</p>
                    <p class="font-bold text-red-700 text-lg">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        @endif

        <hr class="my-2" />

        {{-- Daftar Rekening Tujuan --}}
        <div class="mb-6">
            <p class="text-sm text-gray-600 mb-2">Silahkan transfer ke nomor rekening tertera berikut:</p>

            <div>
                @foreach ($bankAccounts as $bank)
                    <x-users.ui.wallet-card :nameBank="$bank->bank_name" :accountNumber="$bank->account_number" :accountName="$bank->account_name" />
                @endforeach
            </div>
        </div>

        <form action="{{ route('user.payment.store', $bill->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf

            {{-- Hidden fields --}}
            <input type="hidden" name="bill_id" value="{{ $bill->id }}">
            <input type="hidden" name="transfer_date" value="{{ now()->toDateTimeString() }}">
            <input type="hidden" name="sender_name" value="{{ auth()->user()->name ?? 'Anonim' }}">

            <div x-data="{
                rawValue: '',
                get formatted() {
                    if (!this.rawValue) return '';
                    return new Intl.NumberFormat('id-ID').format(this.rawValue);
                }
            }">
                <label for="amount" class="block font-medium text-gray-700 mb-2">
                    Masukan nominal transfer
                </label>

                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-600">Rp</span>
                    <input type="text" x-bind:value="formatted" required
                        x-on:input="
                let val = $event.target.value.replace(/\D/g, '');
                rawValue = val;
            "
                        class="w-full pl-10 bg-gray-100 rounded-lg border-gray-300 shadow-sm
                   focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <!-- Hidden input buat dikirim ke server -->
                <input type="hidden" name="amount" x-model="rawValue">
            </div>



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
                    <small class="text-gray-500">*Pastikan gambar yang diupload hanya berupa bukti transfer bank
                        anda.</small>
                </div>
            </div>

            {{-- Status tagihan utama --}}
            @if ($bill->status == 'installment')
                {{-- Lagi nyicil --}}
                @if ($lastPayments && $lastPayments->status == 'pending')
                    <p class="text-yellow-600 text-sm mt-2 text-center">
                        Cicilan sedang menunggu verifikasi admin, mohon menunggu dan cek berkala di menu riwayat pembayaran.
                    </p>
                    <br>
                    <x-users.ui.user-button href="{{ route('user.home.view') }}" variant="outline" class="w-full">
                        Kembali
                    </x-users.ui.user-button>
                @elseif ($lastPayments && $lastPayments->status == 'verified')
                    <p class="text-green-600 text-sm mt-2 text-center">
                        Cicilan terakhir sudah diverifikasi. Silakan lanjutkan pembayaran berikutnya. untuk informasi sisa
                        tagihan silahkan cek dimenu pembayaran.
                    </p>
                    <x-users.ui.user-button type="submit" variant="primary" class="w-full">
                        Bayar Cicilan Selanjutnya
                    </x-users.ui.user-button>
                @else
                    <x-users.ui.user-button type="submit" variant="primary" class="w-full">
                        Kirim Bukti Cicilan
                    </x-users.ui.user-button>
                @endif
            @elseif ($bill->status == 'unpaid')
                <x-users.ui.user-button type="submit" variant="primary" class="w-full">
                    Kirim Bukti Pembayaran
                </x-users.ui.user-button>
            @elseif ($bill->status == 'paid')
                <p class="text-green-600 text-sm mt-2 text-center">
                    Selamat, tagihan sudah lunas 🎉
                </p>
            @elseif ($bill->status == 'expired')
                <p class="text-red-600 text-sm mt-2 text-center">
                    Tagihan sudah kadaluarsa ❌
                </p>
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
