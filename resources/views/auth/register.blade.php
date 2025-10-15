<x-guest-layout>

    <div class="w-full max-w-lg bg-white p-6 rounded-2xl shadow-lg border">

        <div class="py-2">
            {{-- LOGO --}}
            <div class="flex flex-col items-center justify-center mb-2">

                <img src="{{ asset('/images/logos/athaya-icon.jpeg') }}" width="55" height="55" />


                <x-brand size="sm" :showIcon="false" subtitle="Belajar & Ceria Bersama" href="{{ url('#') }}" />
            </div>

            <h2 class="text-center text-xl font-semibold text-gray-800">
                DAFTAR
            </h2>
        </div>

        <hr class="my-1">

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap*')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-sm" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email*')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password (*min 8 karakter)')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="password" type="password" name="password" required
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')"
                    class="text-sm font-medium text-gray-700" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm" />
            </div>

            <div class="mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="aggrement"
                        class="rounded border-gray-300 text-emerald-600 shadow-sm focus:outline focus:ring-emerald-500"
                        {{ old('aggrement') ? 'checked' : '' }}>
                    <span class="ml-2 text-xs text-gray-600">
                        Saya setuju dengan
                        <a href="{{ route('terms') }}" target="_blank" class="text-emerald-600 underline">
                            Syarat & Ketentuan
                        </a>
                    </span>
                </label>
                @error('aggrement')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            <!-- Buttons -->
            <div class="space-y-5 pt-4 flex flex-col">
                <x-users.ui.user-button type="submit">
                    Daftar
                </x-users.ui.user-button>
                <p class="text-gray-600 text-center">
                    Sudah punya akun? <span><a href="{{ route('login') }}"
                            class="text-emerald-600 font-semibold underline tracking-wider">Masuk</a></span>
                </p>
            </div>
        </form>
    </div>

</x-guest-layout>
