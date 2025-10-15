@extends('layouts.user')

@section('title', 'Detail Siswa - ' . $student->name_student)

@section('content-user')
    <div class="mb-6">
        {{-- Navigasi & Aksi --}}
        <x-users.ui.navigation-detail titleCenter="Detail Siswa" backUrl="{{ route('user.home.view') }}">
            <div class="flex flex-col space-y-3">
                <a href="{{ route('user.student.edit', $student->id) }}"
                    class="flex items-center gap-2 hover:text-emerald-600">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                            <g fill="none">
                                <path fill="currentColor" fill-opacity="0.16"
                                    d="m4.929 19.071l.707-3.536l9.192-9.192l2.829 2.829l-9.193 9.192z" />
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-miterlimit="10" stroke-width="1.5"
                                    d="M19.071 7.757L8.464 18.364l-3.535.707l.707-3.535L16.243 4.929m2.828 2.828a2 2 0 0 0-2.828-2.828m2.828 2.828l-1.414 1.415l-2.829-2.829l1.415-1.414" />
                            </g>
                        </svg>
                    </span> Edit Data
                </a>

                <div x-data="{ open: false }">
                    <button @click="open = true" class="flex items-center gap-2 hover:text-emerald-600">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2">
                                    <path stroke-dasharray="24" stroke-dashoffset="24"
                                        d="M12 20h5c0.5 0 1 -0.5 1 -1v-14M12 20h-5c-0.5 0 -1 -0.5 -1 -1v-14">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s"
                                            values="24;0" />
                                    </path>
                                    <path stroke-dasharray="20" stroke-dashoffset="20" d="M4 5h16">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.4s"
                                            dur="0.2s" values="20;0" />
                                    </path>
                                    <path stroke-dasharray="8" stroke-dashoffset="8" d="M10 4h4M10 9v7M14 9v7">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s"
                                            dur="0.2s" values="8;0" />
                                    </path>
                                </g>
                            </svg>
                        </span>
                        Hapus data siswa</button>

                    {{-- Modal Konfirmasi --}}
                    <div x-show="open" x-transition.opacity
                        class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4"
                        @click.self="open = false">
                        <div class="relative max-w-md w-full bg-white rounded-xl p-6">
                            <x-users.ui.user-button class="absolute -right-3 -top-2"
                                @click="open = false">✕</x-users.ui.user-button>
                            <p class="text-gray-700 text-sm">Untuk penghapusan data siswa, silahkan hubungi Paud Athaya.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </x-users.ui.navigation-detail>
    </div>


    {{-- Kartu Profil --}}
    <div class="bg-white max-w-lg mx-auto rounded-2xl shadow-md overflow-hidden border mb-3">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 h-28 relative">
            <div x-data="{ open: false }" class="absolute left-6 -bottom-10">
                <img src="{{ !empty($student->images_src) ? asset('storage/' . $student->images_src) : asset('images/no-images.jpg') }}"
                    @click="open = true" onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';"
                    alt="Foto {{ $student->name_student }}"
                    class="rounded-full h-24 w-24 border-4 border-white shadow-lg object-cover cursor-pointer">

                {{-- Modal Foto --}}
                <div x-show="open" x-transition.opacity
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-[9999] p-4"
                    @click.self="open = false">
                    <div class="relative max-w-3xl w-full">
                        <x-users.ui.user-button class="absolute -right-3 -top-2"
                            @click="open = false">✕</x-users.ui.user-button>
                        <img src="{{ !empty($student->images_src) ? asset('storage/' . $student->images_src) : asset('images/no-images.jpg') }}"
                            alt="preview-foto-siswa" class="rounded-lg shadow-lg max-h-[80vh] w-auto mx-auto object-contain"
                            onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';">
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-16 px-6 pb-4 text-center">
            <h2 class="text-xl font-bold text-gray-800">{{ $student->name_student }}</h2>
            <p class="text-sm text-gray-500">No.Induk: <span
                    class="text-emerald-600 font-semibold">{{ $student->code_student }}</span>
            </p>
        </div>

        {{-- Informasi Detail --}}
        <div class="px-6 pb-6 grid grid-cols-2 gap-4 text-sm">
            @foreach ([['label' => 'Tanggal Lahir', 'value' => \Carbon\Carbon::parse($student->date_of_birth)->format('d-m-Y')], ['label' => 'Tempat Lahir', 'value' => $student->place_of_birth], ['label' => 'NISN', 'value' => $student->nisn], ['label' => 'Jenis Kelamin', 'value' => $student->gender == 'l' ? 'Laki-laki' : 'Perempuan'], ['label' => 'Agama', 'value' => $student->religion], ['label' => 'Hobi', 'value' => $student->hobbies], ['label' => 'Cita-cita', 'value' => $student->aspiration], ['label' => 'Alamat', 'value' => $student->address], ['label' => 'Orang Tua / Wali', 'value' => $student->user->name]] as $item)
                <div>
                    <p class="text-gray-600">{{ $item['label'] }}</p>
                    <p class="font-bold text-gray-700">{{ $item['value'] }}</p>
                </div>
            @endforeach

            <div>
                <p class="text-gray-500">Status</p>
                <span
                    class="inline-block px-3 py-1 text-xs rounded-full
                    {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </div>
        </div>
    </div>

@endsection
