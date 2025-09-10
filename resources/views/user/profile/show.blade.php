@extends('layouts.user')

@section('title', 'Profile | ' . Auth::user()->name)

@section('content-user')
    <div class=" py-8">

        {{-- Section navigation --}}
        <div class="mb-12 px-4">
            <x-users.ui.navigation-detail titleCenter="Profil saya" backUrl="{{ route('user.home.view') }}">

                <div x-data="{ open: false }">
                    <button @click="open = true" class="text-red-500">Hapus akun?</button>

                    {{-- Modal --}}
                    <div x-show="open" x-transition.opacity
                        class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4"
                        @click.self="open = false">

                        <div class="relative max-w-3xl w-full bg-white rounded-xl p-6">
                            {{-- Tombol close --}}
                            <x-users.ui.user-button class="absolute -right-3 -top-2" @click="open = false">
                                ✕
                            </x-users.ui.user-button>

                            <div>
                                <p>Untuk penghapusan akun, silahkan hubungi Paud Athaya, terima kasih.</p>
                            </div>

                        </div>
                    </div>
                </div>

            </x-users.ui.navigation-detail>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile Avatar & Quick Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <div class="px-6 py-8 text-center">
                            <!-- Avatar Placeholder -->
                            <div class="w-24 h-24 bg-teal-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            </div>

                            <h2 class="text-xl font-bold text-gray-900 mb-1">{{ $user->name }}</h2>

                            <!-- Status Badge -->
                            <div
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                Akun Aktif
                            </div>

                            <!-- Quick Actions -->
                            <div class="mt-6 space-y-2">
                                <x-users.ui.user-button href="{{ route('user.profile.edit') }}" size="sm"
                                    class="w-full">
                                    Edit Profil
                                </x-users.ui.user-button>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow p-3 overflow-hidden">
                        <!-- Basic Information -->
                        <div class="px-4 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Akun</h3>

                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Nama lengkap</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Alamat Email</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Bergabung sejak</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Terakhir diupdate</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y') }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Profile Information -->
                        <div class="px-4 py-4">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informasi Profil</h3>
                                @if (!$profile)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                        Belum lengkap
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        Lengkap
                                    </span>
                                @endif
                            </div>

                            @if ($profile)
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">No. HP</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $profile->phone ?: 'Not provided' }}</dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Tanggal Lahir</dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ $profile->birthdate ? \Carbon\Carbon::parse($profile->birthdate)->format('d/m/Y') : 'Not provided' }}
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Jenis Kelamin</dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ $profile->gender === 'l' ? 'Laki-laki' : 'Perempuan' }}
                                    </div>

                                    <div class="sm:col-span-2">
                                        <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $profile->address ?: 'Not provided' }}
                                        </dd>
                                    </div>
                                </dl>
                            @else
                                <div class="text-center py-8">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <h4 class="text-lg font-medium text-gray-600 mb-2">Lengkapi profil anda</h4>
                                    <p class="text-gray-500 mb-4">Add your personal information to complete your profile.
                                    </p>
                                    <x-users.ui.user-button href="{{ route('user.profile.edit') }}">
                                        Tambah informasi profil
                                    </x-users.ui.user-button>

                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Account Statistics (Optional) -->
                    @if ($user->students()->exists())
                        <div class="mt-6 bg-white shadow-lg rounded-lg overflow-hidden">
                            <div class="px-6 py-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Akun detail</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="text-center p-4 bg-teal-50 rounded-lg">
                                        <div class="text-2xl font-bold text-teal-600">{{ $user->students()->count() }}
                                        </div>
                                        <div class="text-sm text-gray-600">Siswa</div>
                                    </div>

                                    <div class="text-center p-4 bg-green-50 rounded-lg">
                                        <div class="text-2xl font-bold text-green-600">{{ $user->bills()->count() }}</div>
                                        <div class="text-sm text-gray-600">Total Tagihan</div>
                                    </div>

                                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                                        <div class="text-2xl font-bold text-yellow-600">
                                            {{ $user->bills()->where('bills.status', 'unpaid')->count() }}

                                        </div>
                                        <div class="text-sm text-gray-600">Tagihan Pending</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
