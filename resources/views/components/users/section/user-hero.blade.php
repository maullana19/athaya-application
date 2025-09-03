<section class="bg-white flex flex-col-reverse sm:flex-row items-center justify-between lg:gap-6 px-6 py-10 sm:py-20 ">
    <div class="w-full sm:w-1/2 flex flex-col items-center sm:items-start text-center sm:text-left ">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
            Selamat Datang di Layanan Pembayaran Siswa
        </h1>
        <p class="text-gray-600 text-base sm:text-lg mb-6 max-w-md">
            Mudah, cepat, dan aman untuk mengelola pembayaran siswa. Mulai cek pembayaran Anda sekarang!
        </p>
        <!-- Actions -->
        <div class="flex flex-col mt-8 space-y-5 w-full">

            @if (Route::has('login'))
                @auth
                    <x-users.ui.user-button>
                        <a href="{{ url('/dashboard') }}">
                            Kembali
                        </a>
                    </x-users.ui.user-button>
                @else
                    <x-users.ui.user-button>
                        <a href="{{ route('login') }}">
                            Masuk
                        </a>
                    </x-users.ui.user-button>

                    <div class="flex items-center gap-4">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-gray-500 text-sm tracking-wider">Atau</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    @if (Route::has('register'))
                        <x-users.ui.user-button variant="outline">
                            <a href="{{ route('register') }}">
                                Daftar
                            </a>
                        </x-users.ui.user-button>
                    @endif
                @endauth
            @endif

        </div>
    </div>
    <div class="w-full sm:w-1/2 flex justify-center mb-8 sm:mb-0 ">
        <img alt="hero-images"
            src="https://images.unsplash.com/photo-1464582883107-8adf2dca8a9f?auto=format&fit=crop&w=800&q=80"
            class="rounded-xl shadow-lg object-cover h-48 w-80 sm:h-80 sm:w-full" />
    </div>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif
</section>
