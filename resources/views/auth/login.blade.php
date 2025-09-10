@section('title', 'Login')

<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-b from-teal-50 to-teal-100 py-3">
        <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-lg">

            <!-- Logo / Brand -->
            <div class="flex justify-center mb-4">
                <div class="object-cover object-center w-24 h-24">
                    <img src="{{ asset('/images/logos/athaya-icon.jpeg') }}" alt="Logo Athaya">
                </div>

            </div>

            <!-- Title -->
            <h2 class="text-center text-2xl font-semibold text-gray-900">
                Selamat Datang 👋
            </h2>
            <p class="mt-1 text-center text-sm text-gray-600">
                Masuk ke akun <span class="text-teal-600 font-medium">PAUD Athaya</span>
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" x-data="{ loading: false }"
                x-on:submit="loading = true">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                        autocomplete="username"
                        class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="password" type="password" name="password" required
                        autocomplete="current-password"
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
                <div class="space-y-5 pt-4 flex flex-col ">
                    <x-users.ui.user-button type="submit" x-bind:loading="loading" @click="loading = true;">
                        Masuk
                    </x-users.ui.user-button>

                    <p class="text-gray-600 text-center">
                        Belum punya akun? <span><a href="{{ route('register') }}"
                                class="text-emerald-700 font-semibold underline tracking-wider">Daftar</a></span>
                    </p>

                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
