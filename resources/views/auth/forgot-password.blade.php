<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center ">
        <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-lg">

            <div class="mb-4 text-sm text-gray-700">
                Masukan email terdaftar anda. Jika sudah silahkan cek inbox pada email anda untuk diarahkan ke halaman
                Reset Password.
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                        required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex flex-col mt-8 gap-5">
                    <x-users.ui.user-button variant="primary" type="submit">
                        {{ __('Email Password Reset Link') }}
                    </x-users.ui.user-button>

                    <div class="flex items-center gap-4">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="text-gray-500 text-sm tracking-wider">Atau</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <x-users.ui.user-button variant="outline">
                        <a href="{{ route('login') }}">
                            Kembali ke Login
                        </a>
                    </x-users.ui.user-button>
                </div>
            </form>
        </div>
    </div>

</x-guest-layout>
