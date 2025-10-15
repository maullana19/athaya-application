@extends('layouts.user')

@section('title', 'Form Pendaftaran Siswa')

@section('content-user')
    {{-- Section navigation --}}
    <div class="mb-4 py-3">
        <x-users.ui.navigation-detail titleCenter="Pendaftaran Siswa" backUrl="{{ route('user.home.view') }}">

            <div x-data="{ open: false }">
                <button @click="open = true">Bantuan</button>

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
                            <p>Untuk bantuan dalam pendaftaran siswa, jika menemukan masalah, silahkan hubungi Paud Athaya.
                            </p>
                        </div>

                    </div>
                </div>
            </div>

        </x-users.ui.navigation-detail>
    </div>

    <div class="max-w-md mx-auto bg-white shadow-2xl rounded-2xl p-4">
        <div class="mb-3 text-center flex flex-col items-center justify-center space-y-1">
            <span class="text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-8" viewBox="0 0 256 256">
                    <g fill="currentColor">
                        <path d="m224 64l-96 32l-96-32l96-32Z" opacity="0.2" />
                        <path
                            d="m226.53 56.41l-96-32a8 8 0 0 0-5.06 0l-96 32a8 8 0 0 0-5.4 6.75A5 5 0 0 0 24 64v80a8 8 0 0 0 16 0V75.1l33.59 11.19a64 64 0 0 0 20.65 88.05c-18 7.06-33.56 19.83-44.94 37.29a8 8 0 1 0 13.4 8.74C77.77 197.25 101.57 184 128 184s50.23 13.25 65.3 36.37a8 8 0 0 0 13.4-8.74c-11.38-17.46-27-30.23-44.94-37.29a64 64 0 0 0 20.65-88l44.12-14.7a8 8 0 0 0 0-15.18ZM176 120a48 48 0 1 1-86.65-28.45l36.12 12a8 8 0 0 0 5.06 0l36.12-12A47.9 47.9 0 0 1 176 120m-48-32.43L57.3 64L128 40.43L198.7 64Z" />
                    </g>
                </svg>
            </span>
            <h1 class="text-lg font-semibold text-gray-800 mb-2">
                Form Pendaftaran Siswa
            </h1>
            <p class="text-gray-500">Silahkan isi data siswa pada kolom yang telah disediakan</p>
        </div>


        <form action="{{ route('user.student.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6 px-2 py-2" x-data="{ loading: false }" x-on:submit="loading = true">
            @csrf

            {{-- Nama Siswa --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap* </label>
                <input type="text" name="name_student" value="{{ old('name_student') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-500 focus:ring-0">
                @error('name_student')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- NISN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">NISN* <span class="text-xs text-gray-500">Jika belum
                        ada, silahkan
                        input angka '0' sebanyak 10</span></label>
                <input type="text" name="nisn" value="{{ old('nisn') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0"
                    maxlength="10">
                @error('nisn')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tempat Lahir* </label>
                <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
                @error('place_of_birth')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Lahir* </label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
                @error('date_of_birth')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin* </label>
                <select name="gender"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
                    <option value="">-- Pilih --</option>
                    <option value="l" {{ old('gender') === 'l' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="p" {{ old('gender') === 'p' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Agama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Agama* </label>
                <select id="select-religion" name="religion" autocomplete="off"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
                    <option value="">-- Pilih Agama --</option>
                    <option value="islam" {{ old('religion') == 'islam' ? 'selected' : '' }}>Islam</option>
                    <option value="christian" {{ old('religion') == 'christian' ? 'selected' : '' }}>Kristen</option>
                    <option value="budha" {{ old('religion') == 'budha' ? 'selected' : '' }}>Buddha</option>
                    <option value="hindu" {{ old('religion') == 'hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="konghucu" {{ old('religion') == 'konghucu' ? 'selected' : '' }}>Konghucu</option>
                </select>
                @error('religion')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat* </label>
                <textarea name="address" rows="2"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">{{ old('address') }}</textarea>
                @error('address')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700">Hobi </label>
                <input type="text" name="hobbies" value="{{ old('hobbies') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Cita-cita </label>
                <input type="text" name="aspiration" value="{{ old('aspiration') }}"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0">
            </div>

            {{-- Foto --}}
            <div x-data="{
                preview: '{{ isset($data->images_src) ? asset('storage/' . $data->images_src) : '' }}',
                fileChosen(event) {
                    const file = event.target.files[0];
                    if (!file) {
                        this.preview = '{{ isset($data->images_src) ? asset('storage/' . $data->images_src) : '' }}';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = e => this.preview = e.target.result;
                    reader.readAsDataURL(file);
                }
            }" class="mb-6">
                <label class="block text-sm font-medium text-gray-700">
                    Foto
                    <span class="text-xs text-gray-500">(Hanya: PNG, JPG, JPEG. Max 2MB)</span>
                </label>

                <input type="file" name="images_src" accept="image/*"
                    class="w-full mt-1 px-3 py-2 rounded-lg border-gray-500 focus:border-emerald-600 focus:ring-0"
                    @change="fileChosen">

                {{-- Preview --}}
                <template x-if="preview">
                    <div class="mt-3 flex justify-center items-center">
                        <img :src="preview" alt="Preview Foto" class="max-h-48 rounded-lg border">
                    </div>
                </template>

                @error('images_src')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>


            {{-- Tombol --}}
            <div class="grid grid-cols-2 gap-6">

                <x-users.ui.user-button variant="outline" href="{{ route('user.home.view') }}">
                    Batal
                </x-users.ui.user-button>

                <x-users.ui.user-button type="submit" x-bind:loading="loading" @click="loading = true;">
                    Simpan
                </x-users.ui.user-button>

            </div>
        </form>
    </div>
@endsection
