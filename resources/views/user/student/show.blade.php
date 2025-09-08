@extends('layouts.user')

@section('title', 'Detail Siswa - ' . $student->name_student)

@section('content-user')
    <section class="min-h-screen py-6 px-4 bg-gray-50">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-8">
            <div>
                <x-users.ui.user-button size="sm" variant="secondary" href="{{ route('user.home.view') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m14 7l-5 5l5 5" />
                    </svg>
                </x-users.ui.user-button>
            </div>


            <h1 class="font-semibold text-xl text-gray-800">Detail Siswa</h1>

            <div x-data="{ open: false }" class="relative">
                <x-users.ui.user-button type="button" size="sm" variant="secondary" @click="open = !open">
                    ⋮
                </x-users.ui.user-button>

                <div x-show="open" x-transition.opacity
                    class="absolute right-0 mt-2 bg-white shadow-lg p-4 rounded-lg w-44 z-10">
                    <div class="flex flex-col space-y-2">
                        <a href="{{ route('user.student.edit', $student->id) }}" class="hover:text-emerald-600">✏️ Edit</a>
                        <a href="#" class="text-red-500 hover:text-red-600">🗑️ Hapus</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 h-32 relative">
                <div class="absolute left-6 -bottom-12">
                    <img src="{{ asset('storage/' . $student->images_src) }}"
                        class="rounded-full h-24 w-24 border-4 border-white shadow-md object-cover" alt="foto-siswa">
                </div>
            </div>

            <div class="pt-16 px-6 pb-6">
                <h2 class="text-xl font-semibold text-gray-800">{{ $student->name_student }}</h2>
                <p class="text-gray-500">{{ $student->code_student }}</p>
            </div>

            {{-- Info Grid --}}
            <div class="px-6 pb-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Tanggal Lahir</p>
                    <p class="font-medium">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('d-m-Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tempat Lahir</p>
                    <p class="font-medium">{{ $student->place_of_birth }}</p>
                </div>
                <div>
                    <p class="text-gray-500">NISN</p>
                    <p class="font-medium">{{ $student->nisn }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Jenis Kelamin</p>
                    <p class="font-medium">{{ $student->gender == 'l' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Agama</p>
                    <p class="font-medium">{{ $student->religion }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Hobi</p>
                    <p class="font-medium">{{ $student->hobbies }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Cita-cita</p>
                    <p class="font-medium">{{ $student->aspiration }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Alamat</p>
                    <p class="font-medium">{{ $student->address }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Orang Tua / Wali</p>
                    <p class="font-medium">{{ $student->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Status</p>
                    <span
                        class="px-2 py-1 text-xs rounded-full
                    {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>
        </div>
    </section>

@endsection
