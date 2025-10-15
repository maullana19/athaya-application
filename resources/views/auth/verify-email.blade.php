<x-guest-layout>


    <div class="bg-white max-w-lg p-6 rounded-lg shadow text-center">
        <div class="mb-4">
            <p>Langkah selanjutnya, Silahkan cek inbox pada email anda untuk verifikasi akun email anda.</p>
        </div>

        <hr class="my-2" />
        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                <p>Tautan verifikasi baru telah dikirim ke alamat email yang Anda silahkan cek inbox email anda</p>
            </div>
        @endif

        <div class="mt-4 flex flex-col space-y-5">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div class="space-y-3">
                    <p class="text-gray-700">Jika link verifikasi tidak muncul, silahkan tekan tombol berikut.</p>
                    <x-primary-button class="bg-emerald-600">
                        Kirim ulang Verifikasi Email
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="underline font-bold text-sm text-emerald-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Kembali') }}
                </button>
            </form>
        </div>
    </div>

</x-guest-layout>
