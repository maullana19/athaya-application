@extends('layouts.user')

@section('title', 'Sistem pembayaran digital')

@section('content-user')

    <section class="w-full max-w-lg mx-auto py-10 space-y-10">
        {{-- Header --}}
        <div class="text-center space-y-4">
            <h1 class="text-2xl sm:text-xl md:text-3xl font-extrabold text-gray-900 leading-tight">
                Selamat Datang di <span class="text-emerald-600">Sistem Pembayaran Siswa Paud Athaya</span>
            </h1>
            <p class=" text-gray-700 text-base md:text-lg">
                Platform edukatif untuk memantau dan mengelola pembayaran siswa secara mudah, cepat, dan aman.
            </p>
        </div>

        {{-- Search Box --}}
        <div x-data="billSearch()" class="bg-white border rounded-xl shadow-md p-6 space-y-4">
            <p class=" flex items-center justify-center gap-1 text-center text-gray-600 font-semibold">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 48 48">
                        <g fill="none">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"
                                d="M38 4H10a2 2 0 0 0-2 2v36a2 2 0 0 0 2 2h28a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2" />
                            <path d="M28 16c0 1.38-.56 2.63-1.465 3.535A5 5 0 1 1 28 16" />
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"
                                d="m30 23l-3.465-3.465m0 0a5 5 0 1 0-7.071-7.07a5 5 0 0 0 7.072 7.07M17 30h14m-14 6h7" />
                        </g>
                    </svg>
                </span>
                Cari tagihan siswa
            </p>
            <x-text-input x-model="search" @input.debounce.500ms="fetchBills()" type="text" class="w-full "
                placeholder="Masukkan No. Induk Siswa..." />

            <template x-if="loading">
                <p class="text-sm text-gray-500">Sedang mencari data...</p>
            </template>

            <template x-if="!loading && bills.length > 0">
                <div class="mt-4 space-y-4 max-h-96 overflow-y-auto">
                    <p class="text-sm text-emerald-700 font-semibold text-center">
                        ✅ Ditemukan <span x-text="bills.length"></span> tagihan.
                    </p>

                    <template x-for="bill in bills" :key="bill.id">
                        <div class="border border-gray-200 rounded-lg p-4 shadow bg-emerald-100">
                            <h4 class="text-lg font-bold text-gray-800" x-text="bill.student.name_student"></h4>
                            <p class="text-sm text-gray-600" x-text="bill.student.code_student"></p>
                            <hr class="my-2" />
                            <p>Rincian tagihan</p>
                            <template x-for="service in bill.services" :key="service.id">

                                <p class="text-sm text-gray-700" x-text="service.name_service"></p>
                            </template>

                            <div class="flex justify-between gap-3 items-center">
                                <p>Total</p>
                                <p class="text-sm font-semibold text-gray-900">
                                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(bill.amount)"></span>
                                </p>
                            </div>

                            <hr class="my-2" />
                            <p class="text-sm text-red-500 rounded text-right" x-text="translateStatus(bill.status)"></p>
                        </div>
                    </template>

                </div>
            </template>

            <template x-if="!loading && search !== '' && bills.length === 0">
                <p class="text-sm text-red-500 text-center">❌ Tidak ada tagihan ditemukan untuk No. Induk tersebut.</p>
            </template>

            <hr class="my-4">

            {{-- Auth Actions --}}
            <div class="space-y-4 text-center">
                @auth
                    <x-users.ui.user-button href="{{ url('/dashboard') }}" class="w-full" variant="primary">Kembali ke
                        Home</x-users.ui.user-button>
                @else
                    <x-users.ui.user-button href="{{ route('login') }}" class="w-full" variant="primary">
                        Masuk
                    </x-users.ui.user-button>
                    <div class="flex items-center gap-4 justify-center">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-gray-500 text-sm">Atau</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>
                    @if (Route::has('register'))
                        <x-users.ui.user-button variant="outline" class="w-full" href="{{ route('register') }}">
                            Daftar
                        </x-users.ui.user-button>
                    @endif
                @endauth
            </div>
        </div>



    </section>

@endsection

@once
    @push('scripts')
        <script>
            // BILL SEARCH BY CODE
            function billSearch() {
                return {
                    search: '',
                    bills: [],
                    loading: false,
                    async fetchBills() {
                        if (this.search.length < 3) {
                            this.bills = [];
                            return;
                        }
                        this.loading = true;
                        try {
                            const res = await fetch(`/bills/search?code_student=${this.search}`);
                            this.bills = await res.json();
                        } catch (err) {
                            console.error(err);
                        }
                        this.loading = false;
                    },
                    // Mapping status ke bahasa Indo
                    translateStatus(status) {
                        const map = {
                            unpaid: "Belum Lunas",
                            installment: "Menyicil",
                        };
                        return map[status] || status;
                    }
                }
            }
        </script>
    @endpush
@endonce
