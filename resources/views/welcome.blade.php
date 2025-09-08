@extends('layouts.user')

@section('title', 'Welcome to')

@section('content-user')

    <section
        class=" flex justify-center lg:justify-between w-full max-w-6xl  items-center mx-auto px-3 lg:px-8 py-12 gap-12">
        {{-- Left Content --}}
        <div class="flex flex-col justify-center px-0 lg:px-4">
            <div class="space-y-3 lg:space-y-1 mb-12 lg:mb-6">
                <h1 class="text-4xl mb-3 text-gray-800 font-bold tracking-wide">
                    Selamat Datang di Layanan Pembayaran Siswa <span class="text-emerald-700">Paud Athaya</span>
                </h1>
                <p class="text-gray-700 font-semibold">
                    Mudah, cepat, dan aman untuk mengelola pembayaran siswa. Mulai cek pembayaran siswa Anda sekarang!
                </p>
            </div>

            {{-- Search box bill --}}
            <div x-data="billSearch()"
                class="relative flex flex-col space-y-4 lg:space-y-2 mb-12 lg:mb-6 bg-white rounded-xl p-5 border shadow">
                <p class="font-medium text-gray-700 text-center">Cek langsung pembayaran tagihan siswa anda disini.</p>
                <x-text-input x-model="search" @input.debounce.500ms="fetchBills()" type="text" inputmode="numeric"
                    pattern="[0-9]*" maxlength="10" class="bg-gray-100" placeholder="Masukan NISN siswa ..." />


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

                            <div class="bg-gray-100 rounded-lg border border-emerald-100 shadow p-4 pr-6">
                                <h4 class="font-semibold text-gray-900" x-text="bill.student.name_student"></h4>
                                <p class="text-sm text-gray-600">NISN: <span x-text="bill.student.nisn"></span></p>
                                <p class="text-sm"><span x-text="bill.service.name_service"></span></p>
                                <p class="text-sm">Rp <span
                                        x-text="new Intl.NumberFormat('id-ID').format(bill.amount)"></span></p>
                                <p class="text-sm"><span x-text="translateStatus(bill.status)"></span></p>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!loading && search !== '' && bills.length === 0">
                    <p class="text-red-400 text-sm mt-3">Tidak ada tagihan ditemukan.</p>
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

    <section class="w-full max-w-5xl mx-auto bg-white px-3 lg:px-8 py-5 border rounded-xl">
        {{-- Dummy data kegiatan & pengumuman --}}
        @php
            $activities = [
                [
                    'title' => 'Trip ke Kebun Binatang',
                    'description' => 'Siswa-siswi PAUD Athaya mengunjungi kebun binatang untuk belajar mengenal hewan.',
                    'photo_url' => 'https://picsum.photos/400/200?random=1',
                ],
                [
                    'title' => 'Outing Class di Taman Kota',
                    'description' => 'Belajar sambil bermain di taman kota bersama guru dan teman-teman.',
                    'photo_url' => 'https://picsum.photos/400/200?random=2',
                ],
                [
                    'title' => 'Field Trip ke Museum',
                    'description' => 'Kunjungan edukasi ke museum sejarah untuk menambah wawasan siswa.',
                    'photo_url' => 'https://picsum.photos/400/200?random=3',
                ],
            ];

            $announcements = [
                [
                    'title' => 'Libur Semester',
                    'content' => 'Sekolah akan libur semester mulai tanggal 20 Desember hingga 5 Januari.',
                    'created_at' => now()->subDays(2),
                ],
                [
                    'title' => 'Pembayaran SPP',
                    'content' => 'Mohon untuk segera melakukan pembayaran SPP bulan ini sebelum tanggal 10.',
                    'created_at' => now()->subDays(5),
                ],
            ];
        @endphp

        {{-- Section Kegiatan --}}
        <div class="mt-6">
            <h2 class="text-lg font-semibold text-emerald-700 mb-3">📸 Kegiatan Siswa</h2>
            <div class="flex gap-3 overflow-x-auto pb-2">
                @foreach ($activities as $activity)
                    <div class="min-w-[220px] bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <img src="{{ $activity['photo_url'] }}" alt="{{ $activity['title'] }}"
                            class="h-36 w-full object-cover">
                        <div class="p-3">
                            <h3 class="text-sm font-semibold text-gray-800">{{ $activity['title'] }}</h3>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                {{ $activity['description'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Section Pengumuman --}}
        <div class="mt-8">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-emerald-700">📢 Pengumuman</h2>
                <a href="#" class="text-sm text-emerald-600 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($announcements as $announcement)
                    <div class="p-4 rounded-xl border border-gray-200 shadow-sm bg-white hover:bg-gray-50 transition">
                        <h3 class="text-sm font-medium text-gray-800">
                            {{ $announcement['title'] }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                            {{ $announcement['content'] }}
                        </p>
                        <div class="flex justify-between items-center mt-2 text-xs text-gray-400">
                            <span>{{ \Carbon\Carbon::parse($announcement['created_at'])->format('d M Y') }}</span>
                            <a href="#" class="text-emerald-600 hover:underline">Baca</a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500 border border-dashed rounded-lg">
                        Belum ada pengumuman terbaru.
                    </div>
                @endforelse
            </div>
        </div>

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
                        const res = await fetch(`/bills/search?nisn=${this.search}`);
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
