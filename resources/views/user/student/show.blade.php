@extends('layouts.user')

@section('title', 'Detail Siswa -' . $student->name_student)

@section('content-user')
    <div class="max-w-4xl mx-auto px-3 py-8">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            {{-- Header --}}
            <div class="bg-emerald-600 px-6 py-4">
                <h2 class="text-2xl font-semibold text-white">
                    Detail Siswa
                </h2>
            </div>

            {{-- Body --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Foto Siswa --}}
                <div class="md:col-span-1 flex flex-col items-center">
                    @if ($student->images_src)
                        <img src="{{ asset('storage/' . $student->images_src) }}"
                            class="w-40 h-40 rounded-full object-cover shadow-md" alt="Foto {{ $student->name_student }}">
                    @else
                        <div class="w-40 h-40 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                            No Photo
                        </div>
                    @endif
                    <p class="mt-4 font-semibold text-lg">{{ $student->name_student }}</p>
                    <span class="text-gray-500 text-sm">NISN: {{ $student->nisn }}</span>
                </div>

                {{-- Info Utama --}}
                <div class="md:col-span-2 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Tempat Lahir</p>
                            <p class="font-medium">{{ $student->place_of_birth }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                            <p class="font-medium">
                                {{ \Carbon\Carbon::parse($student->date_of_birth)->format('d/M/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Kelamin</p>
                            <p class="font-medium">
                                {{ $student->gender == 'l' ? 'Laki-laki' : 'Perempuan' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Agama</p>
                            <p class="font-medium">{{ $student->religion }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span
                                class="inline-block px-3 py-1 text-sm rounded-full font-semibold
                                     {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($student->status ?? 'Belum Ada') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-medium">{{ $student->address }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Hobi</p>
                            <p class="font-medium">{{ $student->hobbies ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Cita-cita</p>
                            <p class="font-medium">{{ $student->aspiration ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 px-6 py-4 flex space-x-3">

                <x-users.ui.user-button variant="outline" href="{{ route('user.home.view') }}">
                    Kembali
                </x-users.ui.user-button>

                <x-users.ui.user-button href="{{ route('user.student.edit', $student->id) }}">
                    Edit
                </x-users.ui.user-button>

            </div>


            <div x-data="{ open: false }" class="px-6 py-4">
                <!-- Tombol Hapus -->
                <x-users.ui.user-button variant="danger" type="button" @click="open = true">
                    Hapus data siswa?
                </x-users.ui.user-button>

                <!-- Modal Konfirmasi -->
                <div x-show="open" class="fixed inset-0 flex items-center justify-center px-4 bg-black bg-opacity-50 z-50"
                    x-transition>
                    <div class="bg-white  rounded-2xl shadow-xl p-6 max-w-sm w-full">
                        <h2 class="text-lg font-semibold text-gray-900  mb-4">
                            Konfirmasi Penghapusan
                        </h2>
                        <p class="text-sm text-gray-600 mb-6">
                            Untuk penghapusan data siswa, silahkan menghubungi pihak <span class="text-teal-700">Paud
                                Athaya</span> .
                        </p>

                        <div class="flex">
                            <x-users.ui.user-button type="button" size="sm" variant="outline" @click="open = false">
                                Tutup
                            </x-users.ui.user-button>

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
