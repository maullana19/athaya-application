@extends('layouts.user')

@section('title', 'Welcome to')

@section('content-user')

    <section class=" flex justify-center lg:justify-between w-full max-w-4xl  items-center mx-auto px-3 lg:px-8 py-8 gap-12">
        {{-- Left Content --}}
        <div class="flex flex-col justify-center px-0 lg:px-4">
            <div class="space-y-3 lg:space-y-1 mb-12 lg:mb-6">
                <h1 class="text-4xl mb-3 text-gray-50 font-bold tracking-wide">
                    Selamat Datang di Layanan Pembayaran Siswa <span class="text-sky-300 font-semibold">Paud Athaya</span>
                </h1>
                <p class="font-semibold text-gray-100">
                    Mudah, cepat, dan aman untuk mengelola pembayaran siswa. Mulai cek pembayaran siswa Anda sekarang!
                </p>
            </div>

            {{-- Search box bill --}}
            <div x-data="billSearch()"
                class="relative flex flex-col space-y-4 lg:space-y-2 mb-12 lg:mb-6 bg-white rounded-xl p-5 border shadow">
                <p class="font-medium text-gray-700 text-center">Cek langsung pembayaran tagihan siswa anda disini.</p>
                <x-text-input x-model="search" @input.debounce.500ms="fetchBills()" type="text" class="bg-gray-100"
                    placeholder="Masukan No.Induk siswa ..." />

                <template x-if="loading">
                    <p class="text-gray-500 text-sm mt-3">Sedang mencari...</p>
                </template>

                <template x-if="!loading && bills.length > 0">
                    <div
                        class="absolute top-full left-0 space-y-4 mt-3 bg-white p-5 rounded-lg shadow-2xl border w-full max-h-96 overflow-y-auto">
                        <small class="font-medium text-emerald-700 text-center">
                            Hasil ditemukan: <span x-text="bills.length"></span> tagihan tersedia.
                        </small>
                        <template x-for="bill in bills" :key="bill.id">

                            <div class="bg-white rounded-lg border border-sky-100 shadow p-4 pr-6">
                                <h4 class="font-semibold text-gray-900" x-text="bill.student.name_student"></h4>
                                <p class="text-sm text-emerald-600"><span x-text="bill.student.code_student"></span>
                                </p>
                                <hr class="my-2" />
                                <p class="text-sm"><span x-text="bill.service.name_service"></span></p>
                                <p class="text-sm">Rp <span
                                        x-text="new Intl.NumberFormat('id-ID').format(bill.amount)"></span></p>
                                <p class="text-sm"><span x-text="translateStatus(bill.status)"></span></p>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!loading && search !== '' && bills.length === 0">
                    <p class="text-red-400 text-sm mt-3">Tidak ada data/tagihan ditemukan.</p>
                </template>
            </div>

            <!-- Actions Auth -->
            <div class="flex flex-col space-y-4 lg:hidden">
                @if (Route::has('login'))
                    @auth
                        <x-users.ui.user-button href="{{ url('/dashboard') }}" variant="primary">
                            Kembali
                        </x-users.ui.user-button>
                    @else
                        <x-users.ui.user-button href="{{ route('login') }}" variant="primary">
                            Masuk
                        </x-users.ui.user-button>

                        <div class="flex items-center gap-4">
                            <div class="flex-1 border-t border-gray-300"></div>
                            <span class="text-gray-500 text-sm tracking-wider">Atau</span>
                            <div class="flex-1 border-t border-gray-300"></div>
                        </div>

                        @if (Route::has('register'))
                            <x-users.ui.user-button variant="outline" href="{{ route('register') }}">
                                Daftar
                            </x-users.ui.user-button>
                        @endif
                    @endauth
                @endif
            </div>
        </div>

        {{-- Right Content --}}
        <div class="hidden lg:block ">
            <img src="{{ asset('/images/student-bg.jpg') }}" alt="Student Illustration"
                class=" object-cover object-center rounded-lg border shadow-md w-[600px] h-[400px]">
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif

    </section>

    <script>
        // BILL SEARCH BY NISN
        function billSearch() {
            return {
                search: '',
                bills: [],
                loading: false,
                async fetchBills() {
                    if (this.search.length < 5) {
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


@endsection
