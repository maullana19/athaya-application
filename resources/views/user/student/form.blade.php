@extends('layouts.user')

@section('title', 'Form Pendaftaran Siswa')

@section('content-user')
    {{-- Section navigation --}}
    <div class="mb-4 px-4 py-8">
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


    <div class="max-w-md mx-auto bg-white shadow-2xl rounded-2xl px-6 py-6 mb-6">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">📚 Form Pendaftaran Siswa</h1>
            <p class="text-gray-600">Silahkan isi data siswa pada kolom yang telah disediakan</p>
        </div>


        <form action="{{ route('user.student.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6 px-2 py-2">
            @csrf

            {{-- Nama Siswa --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap* </label>
                <input type="text" name="name_student" value="{{ old('name_student') }}"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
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
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('nisn')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tempat Lahir* </label>
                <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('place_of_birth')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Lahir* </label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('date_of_birth')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin* </label>
                <select name="gender"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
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
                <select name="religion"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                    <option value="">-- Pilih Agama --</option>
                    <option value="islam" {{ old('religion') == 'islam' ? 'selected' : '' }}>Islam</option>
                    <option value="christian" {{ old('religion') == 'christian' ? 'selected' : '' }}>Kristen</option>
                    <option value="budha" {{ old('religion') == 'budha' ? 'selected' : '' }}>Buddha</option>
                    <option value="hindu" {{ old('religion') == 'hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="konghucu" {{ old('religion') == 'konghucu' ? 'selected' : '' }}>Konghucu</option>
                    <option value="others" {{ old('religion') == 'others' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('religion')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat* </label>
                <textarea name="address" rows="2"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">{{ old('address') }}</textarea>
                @error('address')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700">Hobi </label>
                <input type="text" name="hobbies" value="{{ old('hobbies') }}"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Cita-cita </label>
                <input type="text" name="aspiration" value="{{ old('aspiration') }}"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
            </div>


            {{-- Foto  --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Foto </label>
                <input type="file" name="images_src" accept="image/*"
                    class="w-full mt-1 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('images_src')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="grid grid-cols-2 gap-6">
                <x-users.ui.user-button variant="outline" href="{{ route('user.home.view') }}">
                    Batal
                </x-users.ui.user-button>
                <x-users.ui.user-button type="submit">
                    Simpan
                </x-users.ui.user-button>

            </div>
        </form>
    </div>
@endsection
