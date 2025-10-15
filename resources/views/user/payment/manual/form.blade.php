@extends('layouts.user')

@section('title', 'Pembayaran Tagihan')

@section('content-user')
    <div class="py-3">
        <x-users.ui.navigation-detail titleCenter="Detail pembayaran" backUrl="{{ route('user.home.view') }}">
            <div class="flex flex-col space-y-5">
                <a href="#" class="text-emerald-600 font-medium hover:underline flex items-center gap-1">
                    Bantuan
                </a>
            </div>
        </x-users.ui.navigation-detail>
    </div>

    <div class="max-w-lg mx-auto bg-white border rounded-2xl shadow-lg p-6">

        {{-- Judul --}}
        <div class="text-center">
            <h2 class="text-xl font-bold ">Form Pembayaran</h2>
            <p class="text-sm text-gray-600">Silakan isi data pembayaran sesuai tagihan yang tertera</p>
        </div>

        <hr class="my-3" />

        {{-- Informasi Tagihan --}}
        <div>

            <div class="flex justify-between gap-2 items-center mb-2">
                <h3 class="flex items-center gap-2 text-gray-600"> <span><svg xmlns="http://www.w3.org/2000/svg"
                            class="size-4" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M9 6h12M9 12h12M9 18h8M4 7a1 1 0 1 0 0-2a1 1 0 0 0 0 2Zm0 6a1 1 0 1 0 0-2a1 1 0 0 0 0 2Zm0 6a1 1 0 1 0 0-2a1 1 0 0 0 0 2Z" />
                        </svg></span> Rincian Tagihan
                </h3>

                <p class="text-xs">{{ $bill->short_bill_id }}</p>

            </div>

            <div class="space-y-1 text-xs">
                @foreach ($bill->services as $service)
                    <div class="flex justify-between items-end mb-1 gap-2">
                        <p class="line-clamp-1">{{ $service->name_service ?? '-' }}</p>
                        <p class="text-nowrap">
                            Rp {{ number_format($service->pivot->price ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center py-2 text-sm">
                <span class=" ">Total Tagihan</span>
                <span class="font-bold">Rp
                    {{ number_format($bill->amount, 0, ',', '.') }}</span>
            </div>

            @if ($bill->status === 'installment')
                <hr class="my-3" />
                <div class="flex flex-col space-y-2 text-sm py-2">
                    <div>
                        <p class="font-semibold">Rincian cicilan :</p>
                    </div>
                    <div class=" flex items-center justify-between">
                        <p class="">Total Terbayar</p>
                        <p class=" text-green-500">Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="">Sisa tagihan</p>
                        <p class="font-bold text-red-500">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @endif

        </div>

        <hr class="my-3" />

        {{-- Rekening Tujuan --}}
        <div class="space-y-1">
            <h3 class="font-semibold">Rekening Tujuan</h3>
            <p class="text-sm mb-2 text-gray-600">Pembayaran hanya melalui transfer bank ke nomor rekening berikut:</p>
            @foreach ($bankAccounts as $bank)
                <x-users.ui.wallet-card :nameBank="$bank->bank_name" :accountNumber="$bank->account_number" :accountName="$bank->account_name" />
            @endforeach
        </div>

        <hr class="my-3" />

        {{-- Form Upload Bukti --}}
        <form action="{{ route('user.payment.store', $bill->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-5" x-data="{ loading: false }" x-on:submit="loading = true">
            @csrf

            {{-- Hidden --}}
            <input type="hidden" name="bill_id" value="{{ $bill->id }}">
            <input type="hidden" name="transfer_date" value="{{ now()->toDateTimeString() }}">
            <input type="hidden" name="sender_name" value="{{ auth()->user()->name ?? 'Anonim' }}">

            {{-- Upload Bukti Transfer --}}
            <div>
                <label for="proof" class="block font-medium mb-2">Upload Bukti Transfer</label>
                <label for="proof"
                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6h.1a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="text-sm text-gray-600"><span class="font-semibold">Ketuk di sini</span> atau drag & drop
                        </p>
                        <small class=" text-gray-500">PNG, JPG, JPEG, (max 2MB)</small>
                    </div>
                    <input id="proof" type="file" name="proof" class="hidden" accept="image/*,.pdf" required />
                </label>

                @error('proof')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror

                <div id="preview-container" class="mt-3 hidden">
                    <p class="text-sm text-gray-600 mb-3">Preview</p>
                    <img id="preview-image" class="w-55 h-55 object-cover rounded-lg shadow" />
                    <p id="preview-file" class="text-sm text-gray-600"></p>
                </div>

                <small class="text-gray-600 mt-2">*Pastikan gambar yang diupload hanya berupa bukti transfer bank
                    Anda.</small>
            </div>

            <hr class="my-3" />

            {{-- Nominal Transfer --}}
            <div x-data="{
                rawValue: '',
                maxAmount: {{ $bill->amount }},
                get formatted() {
                    return this.rawValue ? new Intl.NumberFormat('id-ID').format(this.rawValue) : '';
                },
                get isValid() {
                    return this.rawValue && parseInt(this.rawValue) <= this.maxAmount;
                }
            }">
                <label for="amount" class="block font-medium  mb-2">Masukan Nominal transfer</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-600">Rp</span>
                    <input type="text" x-bind:value="formatted"
                        x-on:input="rawValue = $event.target.value.replace(/\D/g, '')" required
                        class="w-full pl-10 bg-gray-100 rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <template x-if="!isValid && rawValue">
                        <p class="text-red-500 text-sm mt-2">
                            Nominal tidak boleh lebih dari Rp {{ number_format($bill->amount, 0, ',', '.') }}
                        </p>
                    </template>

                </div>
                <input type="hidden" name="amount" x-model="rawValue">
            </div>

            <hr class="my-3" />

            {{-- Status dan Tombol --}}
            <div class="space-y-2">
                @if ($bill->status === 'paid')
                    <p class="text-green-600 text-sm text-center">
                        Tagihan sudah lunas. Terima kasih
                    </p>
                @elseif ($bill->status === 'installment')
                    <button type="submit"
                        x-bind:class="!isValid ? 'opacity-40 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                        :disabled="!isValid" x-bind:loading="loading" @click="loading = true;"
                        class="w-full bg-emerald-600 px-4 py-2 rounded-lg font-semibold transition text-white">
                        Kirim Pembayaran
                    </button>
                @elseif ($lastPayment && $lastPayment->status === 'pending')
                    <p class="text-yellow-600 text-sm text-center">
                        Bukti pembayaran sedang menunggu verifikasi admin. Mohon cek berkala di menu riwayat pembayaran.
                    </p>
                @elseif ($lastPayment && $lastPayment->status === 'rejected')
                    <p class="text-red-600 text-sm text-center">
                        Bukti pembayaran sebelumnya ditolak. Silakan kirim ulang bukti yang valid.
                    </p>
                    <button type="submit"
                        x-bind:class="!isValid ? 'opacity-40 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                        :disabled="!isValid"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold transition">
                        Kirim Ulang Bukti Pembayaran
                    </button>
                @else
                    <button type="submit"
                        x-bind:class="!isValid ? 'opacity-40 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                        :disabled="!isValid"
                        class="w-full bg-emerald-600 px-4 py-2 rounded-xl font-semibold transition text-white">
                        Kirim Bukti Pembayaran
                    </button>
                @endif
            </div>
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
