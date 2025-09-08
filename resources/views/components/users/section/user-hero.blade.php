<section
    class="min-h-screen flex items-center justify-center px-6 py-10 bg-gradient-to-br from-emerald-50 to-emerald-100">
    <div class="max-w-5xl w-full grid lg:grid-cols-2 gap-10 items-center">
        {{-- Left Content --}}
        <div class="space-y-6">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-800 leading-tight">
                Selamat Datang di <br>
                <span class="text-emerald-700">Layanan Pembayaran Siswa</span>
                <br>Paud Athaya
            </h1>
            <p class="text-gray-600 text-lg">
                Mudah, cepat, dan aman untuk mengelola pembayaran siswa.
                Mulai cek tagihan Anda sekarang!
            </p>

            {{-- Form --}}
            <div class="bg-white rounded-2xl shadow-lg border p-6 space-y-5">
                <p class="font-semibold text-gray-700 text-center">
                    Cek pembayaran tagihan siswa anda
                </p>
                <form action="#" method="GET" class="space-y-4">
                    <x-text-input placeholder="Masukan nama siswa" />
                    <x-users.ui.user-button size="sm" class="w-full">
                        Cek Tagihan
                    </x-users.ui.user-button>
                </form>
            </div>

            {{-- Actions --}}
            <div class="pt-4 space-y-4">
                @if (Route::has('login'))
                    @auth
                        <x-users.ui.user-button href="{{ url('/dashboard') }}">
                            Kembali
                        </x-users.ui.user-button>
                    @else
                        <x-users.ui.user-button href="{{ route('login') }}">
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

        {{-- Right Illustration --}}
        <div class="hidden lg:flex justify-center">
            <img src="{{ asset('images/illustration-student.png') }}" alt="Ilustrasi Pembayaran"
                class="max-w-sm w-full drop-shadow-2xl">
        </div>
    </div>
</section>
