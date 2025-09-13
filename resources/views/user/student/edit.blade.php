@extends('layouts.user')

@section('title', 'Form Edit Siswa')

@section('content-user')
    <div class="max-w-md mx-auto bg-white shadow-lg rounded-2xl p-6 mt-4">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">- Form edit data siswa -</h1>

        <form action="{{ route('user.student.update', $student->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-5" x-data="{ loading: false }" x-on:submit="loading = true">
            @csrf
            @method('PUT')

            {{-- Nama Siswa --}}
            <div>
                <label class="block text-sm font-medium text-gray-500">Nama Lengkap</label>
                <input type="text" name="name_student" value="{{ old('name_student', $student->name_student) }}"
                    class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('name_student')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- NISN --}}
            <div>
                <label class="block text-sm font-medium text-gray-500">NISN </label>
                <input type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}"
                    class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                @error('nisn')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tempat & Tanggal Lahir --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tempat Lahir</label>
                    <input type="text" name="place_of_birth"
                        value="{{ old('place_of_birth', $student->place_of_birth) }}"
                        class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                    @error('place_of_birth')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth"
                        value="{{ old('date_of_birth', \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d')) }}"
                        class="w-full mt-2 px-3 py-2 border border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                    @error('date_of_birth')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Jenis Kelamin --}}
            <div>
                <label class="block text-sm font-medium text-gray-500">Jenis Kelamin</label>
                <select name="gender"
                    class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                    <option value="">-- Pilih --</option>
                    <option value="l" {{ old('gender', $student->gender) === 'l' ? 'selected' : '' }}>Laki-laki
                    </option>
                    <option value="p" {{ old('gender', $student->gender) === 'p' ? 'selected' : '' }}>Perempuan
                    </option>
                </select>
                @error('gender')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Agama --}}
            <div>
                <label class="block text-sm font-medium text-gray-500">Agama</label>
                <select name="religion"
                    class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                    <option value="">-- Pilih Agama --</option>
                    <option value="islam" {{ old('religion', $student->religion) == 'islam' ? 'selected' : '' }}>Islam
                    </option>
                    <option value="christian" {{ old('religion', $student->religion) == 'christian' ? 'selected' : '' }}>
                        Kristen</option>
                    <option value="budha" {{ old('religion', $student->religion) == 'budha' ? 'selected' : '' }}>Buddha
                    </option>
                    <option value="hindu" {{ old('religion', $student->religion) == 'hindu' ? 'selected' : '' }}>Hindu
                    </option>
                    <option value="konghucu" {{ old('religion', $student->religion) == 'konghucu' ? 'selected' : '' }}>
                        Konghucu</option>
                    <option value="others" {{ old('religion', $student->religion) == 'others' ? 'selected' : '' }}>Lainnya
                    </option>
                </select>
                @error('religion')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-gray-500">Alamat</label>
                <textarea name="address" rows="2"
                    class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">{{ old('address', $student->address) }}</textarea>
                @error('address')
                    <small class="text-red-600">{{ $message }}</small>
                @enderror
            </div>

            {{-- Hobi & Cita-cita --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Hobi</label>
                    <input type="text" name="hobbies" value="{{ old('hobbies', $student->hobbies) }}"
                        class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Cita-cita</label>
                    <input type="text" name="aspiration" value="{{ old('aspiration', $student->aspiration) }}"
                        class="w-full mt-2 px-3 py-2 border-0 border-b border-gray-300 focus:border-blue-500 focus:ring-0">

                </div>
            </div>

            {{-- Foto Siswa --}}
            <div class="flex justify-between items-center gap-6 mb-8">
                <div>
                    @if ($student->images_src)
                        <img src="{{ asset('storage/' . $student->images_src) }}" alt="Foto"
                            class="my-3 w-16 h-16 object-cover rounded-full border border-gray-400">
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Foto Siswa</label>
                    <input type="file" name="images_src" accept="image/*"
                        class="w-full mt-1 py-2 border rounded-lg focus:ring focus:ring-emerald-300 focus:outline-none">

                    @error('images_src')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="py-3">
                <small class="text-gray-500">* Pastikan data yang diubah sudah benar.</small>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between gap-5 mt-6">
                <x-users.ui.user-button class="w-full" variant="outline" href="{{ route('user.home.view') }}">
                    Batal
                </x-users.ui.user-button>
                <x-users.ui.user-button class="w-full" type="submit" x-bind:loading="loading" @click="loading = true;">
                    Simpan
                </x-users.ui.user-button>

            </div>
        </form>
    </div>
@endsection
