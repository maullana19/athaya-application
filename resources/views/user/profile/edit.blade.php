@extends('layouts.user')

@section('title', 'Edit | ' . Auth::user()->name)

@section('content-user')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-2 lg:px-8">
            <!-- Header -->
            <div class="mb-8 px-6">
                <h1 class="text-xl font-bold text-gray-100">Ubah Profil</h1>
                <p class="text-gray-200 mt-2">Silahkan update informasi akun dan biodata anda, jika diperlukan.</p>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-2 py-2 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Form Container -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                <form method="POST" action="{{ route('user.profile.update') }}" x-data="{ loading: false }"
                    x-on:submit="loading = true">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information Section -->
                    <div class="px-6 py-4 border">
                        <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">Informasi Akun</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama
                                    Lengkap</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('name') border-red-500 @enderror"
                                    required autofocus />
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email
                                    Address</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('email') border-red-500 @enderror"
                                    disabled>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password
                                    baru</label>
                                <input id="password" type="password" name="password"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('password') border-red-500 @enderror">
                                <p class="mt-1 text-sm text-gray-400">*Biarkan kosong jika tidak merubah password.</p>
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password-confirm"
                                    class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                <input id="password-confirm" type="password" name="password_confirmation"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information Section -->
                    <div class="px-6 py-6">
                        <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">Informasi Profil</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">No.HP</label>
                                <input id="phone" type="text" name="phone"
                                    value="{{ old('phone', $profile->phone ?? '') }}"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Birth Date -->
                            <div>
                                <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Tanggal
                                    Lahir</label>
                                <input id="birthdate" type="date" name="birthdate"
                                    value="{{ old('birthdate', $profile->birthdate ?? '') }}"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('birthdate') border-red-500 @enderror">
                                @error('birthdate')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Gender -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Jenis
                                    Kelamin</label>
                                <select id="gender" name="gender"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors @error('gender') border-red-500 @enderror">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="l"
                                        {{ old('gender', $profile->gender ?? '') == 'l' ? 'selected' : '' }}>Pria
                                    </option>
                                    <option value="female" {{ old('p', $profile->gender ?? '') == 'p' ? 'selected' : '' }}>
                                        Wanita
                                    </option>
                                </select>
                                @error('gender')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Address (Full Width) -->
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                <textarea id="address" name="address" rows="3"
                                    class="w-full px-3 py-2 border  rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors resize-none @error('address') border-red-500 @enderror"
                                    placeholder="Enter your full address">{{ old('address', $profile->address ?? '') }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-teal-300 flex justify-between items-center gap-4">
                        <x-users.ui.user-button variant="outline" href="{{ route('user.home.view') }}">
                            Batal
                        </x-users.ui.user-button>

                        <x-users.ui.user-button type="submit" x-bind:loading="loading">
                            Update Profil
                        </x-users.ui.user-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
