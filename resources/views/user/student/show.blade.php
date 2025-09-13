@extends('layouts.user')

@section('title', 'Detail Siswa - ' . $student->name_student)

@section('content-user')
    <section class="py-6 px-4 ">

        {{-- Section navigation --}}
        <div class="mb-12">
            <x-users.ui.navigation-detail titleCenter="Detail Siswa" backUrl="{{ route('user.home.view') }}">

                <div class="flex flex-col space-y-5">
                    <a href="{{ route('user.student.edit', $student->id) }}" class="hover:text-emerald-600">✏️ Edit</a>

                    <div x-data="{ open: false }">
                        <button @click="open = true" class="text-red-500">Hapus data siswa?</button>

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
                                    <p>Untuk penghapusan data siswa, silahkan hubungi Paud Athaya</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </x-users.ui.navigation-detail>
        </div>

        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 h-32 relative">
                <div x-data="{ open: false }" class="absolute left-6 -bottom-9">
                    <!-- Foto kecil -->
                    <img src="{{ !empty($student->images_src) ? asset('storage/' . $student->images_src) : asset('images/no-images.jpg') }}"
                        @click="open = true" onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';"
                        alt="Foto {{ $student->name_student }}"
                        class="rounded-full h-24 w-24 border-4 border-white shadow-md object-cover cursor-pointer">

                    <!-- Modal -->
                    <div x-show="open" x-transition.opacity
                        class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4"
                        @click.self="open = false">

                        <div class="relative max-w-3xl w-full">
                            <!-- Tombol close -->
                            <x-users.ui.user-button class="absolute -right-3 -top-2" @click="open = false">
                                ✕
                            </x-users.ui.user-button>

                            <!-- Foto besar -->
                            <img src="{{ !empty($student->images_src) ? asset('storage/' . $student->images_src) : asset('images/no-images.jpg') }}"
                                alt="preview-foto-siswa"
                                class="rounded-lg shadow-lg max-h-[80vh] w-auto mx-auto object-contain"
                                onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';">
                        </div>
                    </div>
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
