@section('title', 'Login')

<x-guest-layout>
    <div class="w-full max-w-lg rounded-xl shadow-lg bg-white p-8">

        <div class="py-2">
            {{-- LOGO --}}
            <div class="flex flex-col items-center justify-center mb-2">

                <img src="{{ asset('/images/logos/athaya-icon.jpeg') }}" width="55" height="55" />


                <x-brand size="sm" :showIcon="false" subtitle="Belajar & Ceria Bersama" href="{{ url('#') }}" />
            </div>

            <h2 class="text-center text-xl font-semibold text-gray-800">
                LOGIN
            </h2>
        </div>


        {{-- SESSION NOTIFICATION --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <hr class="my-1">

        {{-- FORM LOGIN --}}
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                    autocomplete="username"
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                    class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm" />
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between text-sm">
                <label for="remember_me" class="flex items-center gap-2">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                    <span class="text-gray-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-teal-600 hover:text-teal-800 font-medium">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Buttons -->
            <div class="space-y-5 pt-4 flex flex-col">
                <x-users.ui.user-button type="submit">
                    Masuk
                </x-users.ui.user-button>

                <p class="text-gray-600 text-center">
                    Belum punya akun? <span><a href="{{ route('register') }}"
                            class="text-emerald-700 font-semibold underline tracking-wider">Daftar</a></span>
                </p>

            </div>
        </form>
    </div>

</x-guest-layout>
