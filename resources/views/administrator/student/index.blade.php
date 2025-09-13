@extends('layouts.app')

@section('title', 'Admin | Data Siswa')

@section('content')

    <x-datatable :data="$dataStudent" :title="'Data Siswa '" :columns="['NO', 'NAMA SISWA', 'NO.INDUK', 'ORTU/WALI', 'EMAIL WALI', 'NISN', 'TGL.LAHIR', 'STATUS', 'ACTION']">
        <x-slot name="perPage">

            <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                <select
                    class="dark:bg-dark-900 shadow-theme-sm focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11  text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                    @change="window.location = '?per_page=' + $event.target.value">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                </select>
                <span
                    class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                    <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>

        </x-slot>

        <x-slot name="buttonAction">
            <x-modal-default id="modal-add-student" title="Buat Data Siswa" buttonText="+ Data Siswa" saveText="Simpan"
                :showSave="true" action="{{ route('admin.student.store') }}" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="status" value="active">

                <div
                    class="py-6 px-6 grid mt-6 sm:grid-cols-1 xl:grid-cols-2 gap-6 h-[372px] overflow-y-auto border rounded-lg text-theme-xl">

                    <div x-data="{
                        open: false,
                        search: '',
                        selected: null,
                        options: @js($dataUsers)
                    }">
                        <label for="user_id" class="block mb-2  font-medium text-gray-700">Pilih Orang
                            tua/wali</label>
                        <div class="relative">
                            <!-- Input pencarian -->
                            <input type="text" x-model="search" @focus="open = true"
                                placeholder="Ketik disini untuk mencari ortu/wali"
                                class="w-full border rounded-lg px-4 py-2.5 dark:bg-gray-900 dark:text-white" />

                            <!-- Dropdown -->
                            <ul x-show="open"
                                class="absolute z-50 mt-1 h-[212px] w-full overflow-y-auto rounded-lg border shadow-theme-lg bg-white dark:bg-gray-900 dark:text-white">
                                <template
                                    x-for="user in options.filter(o => o.name.toLowerCase().includes(search.toLowerCase()) || (o.email && o.email.toLowerCase().includes(search.toLowerCase())))"
                                    :key="user.id">
                                    <li @click="selected = user; search = user.name; open = false"
                                        class="cursor-pointer px-4 py-2 text-gray-800 hover:bg-gray-200 dark:hover:bg-gray-800">
                                        <span x-text="user.name"></span> |
                                        <span x-text="user.email"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <!-- hidden input untuk kirim ke backend -->
                        <input type="hidden" name="user_id" x-bind:value="selected ? selected.id : ''">
                    </div>


                    {{-- Nama Lengkap --}}
                    <div class="mb-4">
                        <label for="name_student" class="block mb-2  font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name_student" id="name_student"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                    </div>

                    {{-- NISN --}}
                    <div class="mb-4">
                        <label for="nisn" class="block mb-2  font-medium text-gray-700">NISN</label>
                        <input type="text" name="nisn" id="nisn"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            maxlength="10" required>
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="mb-4">
                        <label for="place_of_birth" class="block mb-2  font-medium text-gray-700">Tempat
                            Lahir</label>
                        <input type="text" name="place_of_birth" id="place_of_birth"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                    </div>

                    {{-- Tanggal Lahir --}}

                    <div>
                        <label class="mb-1.5 block text-gray-700 dark:text-gray-400">
                            Tanggal Lahir
                        </label>

                        <div class="relative">
                            <input type="text" name="date_of_birth" id="date_of_birth"
                                class="datepicker-custom h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5  text-gray-800"
                                placeholder="Pilih tanggal" />

                            <span class=" absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z"
                                        fill="" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="mb-4">
                        <label for="gender" class="block mb-2  font-medium text-gray-700">Jenis Kelamin</label>
                        <select name="gender" id="gender"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                            <option value="">-- Pilih --</option>
                            <option value="l">Laki-laki</option>
                            <option value="p">Perempuan</option>
                        </select>
                    </div>

                    {{-- Agama --}}
                    <div class="mb-4">
                        <label for="religion" class="block mb-2  font-medium text-gray-700">Agama</label>
                        <select name="religion" id="religion"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                            <option value="">-- Pilih --</option>
                            <option value="islam">Islam</option>
                            <option value="kristen">Kristen</option>
                            <option value="katolik">Katolik</option>
                            <option value="hindu">Hindu</option>
                            <option value="buddha">Buddha</option>
                            <option value="konghucu">Konghucu</option>
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-4 col-span-2">
                        <label for="address" class="block mb-2  font-medium text-gray-700">Alamat</label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required></textarea>
                    </div>

                    {{-- Hobi --}}
                    <div class="mb-4">
                        <label for="hobbies" class="block mb-2  font-medium text-gray-700">Hobi</label>
                        <input type="text" name="hobbies" id="hobbies"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                    </div>

                    {{-- Cita-cita --}}
                    <div class="mb-4">
                        <label for="aspiration" class="block mb-2  font-medium text-gray-700">Cita-cita</label>
                        <input type="text" name="aspiration" id="aspiration"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                    </div>

                    {{-- Foto --}}
                    <div class="mb-4 col-span-2">
                        <label for="images_src" class="block mb-2  font-medium text-gray-700">Foto</label>
                        <input type="file" name="images_src" id="images_src"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                    </div>

                    <div class="col-span-2">
                        <p class="text-error-500">* Pastikan semua data siswa sudah benar sebelum menyimpan.</p>
                    </div>

                </div>
            </x-modal-default>
        </x-slot>

        <x-slot name="buttonDeleteAll">
            <form action="{{ route('admin.student.destroyAll') }}" method="POST"
                onsubmit="return confirm('Yakin hapus semua data siswa?, silahkan backup terlebih dahulu agar data lama tersimpan.')">
                @csrf
                @method('DELETE')
                <x-button-primary type="submit" variant="danger">Hapus Semua</x-button-primary>
            </form>
        </x-slot>

        <x-slot name="buttonExport">
            <a href="{{ route('admin.student.export') }}">
                <x-button-primary variant="outlined">Export </x-button-primary>
            </a>
        </x-slot>


        @foreach ($dataStudent as $index => $listStudent)
            <tr>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $index + 1 }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listStudent->name_student }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listStudent->code_student }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listStudent->user->name }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listStudent->user->email }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listStudent->nisn }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ \Carbon\Carbon::parse(trim($listStudent->date_of_birth))->format('d/m/Y') }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    <span
                        class="{{ $listStudent->status === 'active'
                            ? 'bg-success-500 text-white px-2 py-1 rounded-lg'
                            : 'bg-error-500 text-white px-2 py-1 rounded-lg' }}">
                        {{ $listStudent->status === 'active' ? 'Aktif' : 'Non Aktif' }}
                    </span>

                </td>

                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    <div class="flex items-center gap-3">

                        {{-- EDIT STUDENT --}}
                        <x-modal-default id="modal-edit-{{ $listStudent->id }}" title="Detail/Edit Data Siswa"
                            buttonText="Detail" buttonType="icon" saveText="Update" :showSave="true"
                            action="{{ route('admin.student.update', $listStudent->id) }}" method="PUT">
                            <x-slot:icon>
                                <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-brand-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </x-slot:icon>

                            <div
                                class="p-6 grid sm:grid-cols-1 xl:grid-cols-2 gap-8 h-[372px] overflow-y-auto rounded-lg text-theme-xl">

                                <div x-data="{
                                    open: false,
                                    search: '{{ old('search', $listStudent->user?->name ?? '') }}',
                                    selected: {{ Js::from($listStudent->user ?? null) }},
                                    options: @js($dataUsers)
                                }">
                                    <label for="user_id" class="block mb-2  font-medium text-gray-700">
                                        Pilih Orang tua/wali
                                    </label>
                                    <div class="relative">
                                        <!-- Input search -->
                                        <input type="text" x-model="search" @focus="open = true"
                                            placeholder="Ketik disini untuk mencari ortu/wali"
                                            class="w-full border rounded-lg px-4 py-2.5 dark:bg-gray-900 dark:text-white" />

                                        <!-- Dropdown result -->
                                        <ul x-show="open"
                                            class="absolute z-50 mt-1 h-[212px] w-full overflow-y-auto rounded-lg border shadow-theme-lg bg-white dark:bg-gray-900 dark:text-white">
                                            <template
                                                x-for="user in options.filter(o => o.name.toLowerCase().includes(search.toLowerCase()) || (o.email && o.email.toLowerCase().includes(search.toLowerCase())))"
                                                :key="user.id">
                                                <li @click="selected = user; search = user.name; open = false"
                                                    class="cursor-pointer px-4 py-2 text-gray-800 hover:bg-gray-200 dark:hover:bg-gray-800">
                                                    <span x-text="user.name"></span> |
                                                    <span x-text="user.email"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>

                                    <!-- hidden input untuk kirim ke backend -->
                                    <input type="hidden" name="user_id" x-bind:value="selected ? selected.id : ''">
                                </div>

                                {{-- Nama Lengkap --}}
                                <div>
                                    <label for="name_student" class="block mb-2  font-medium text-gray-700">Nama
                                        Lengkap</label>
                                    <input type="text" name="name_student" id="name_student"
                                        value="{{ old('name_student', $listStudent->name_student ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>
                                </div>

                                {{-- NISN --}}
                                <div>
                                    <label for="nisn" class="block mb-2  font-medium text-gray-700">NISN</label>
                                    <input type="text" name="nisn" id="nisn"
                                        value="{{ old('nisn', $listStudent->nisn ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        maxlength="10" required>
                                </div>

                                {{-- NIS --}}
                                <div>
                                    <label for="code_student" class="block mb-2  font-medium text-gray-700">NIS</label>
                                    <input type="text" name="code_student" id="code_student"
                                        value="{{ old('code_student', $listStudent->code_student ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>
                                </div>

                                {{-- Tempat Lahir --}}
                                <div>
                                    <label for="place_of_birth" class="block mb-2  font-medium text-gray-700">Tempat
                                        Lahir</label>
                                    <input type="text" name="place_of_birth" id="place_of_birth"
                                        value="{{ old('place_of_birth', $listStudent->place_of_birth ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>
                                </div>

                                {{-- Tanggal Lahir --}}

                                <div>
                                    <label class="mb-1.5 block text-gray-700 dark:text-gray-400">
                                        Tanggal Lahir
                                    </label>

                                    <div class="relative">
                                        <input type="text" name="date_of_birth" id="date_of_birth"
                                            value="{{ old('date_of_birth', isset($listStudent->date_of_birth) ? \Carbon\Carbon::parse($listStudent->date_of_birth)->format('Y-m-d') : '') }}"
                                            class="datepicker-custom h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5  text-gray-800"
                                            placeholder="Pilih tanggal" />

                                        <span
                                            class=" absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z"
                                                    fill="" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                {{-- Jenis Kelamin --}}
                                <div>
                                    <label for="gender" class="block mb-2  font-medium text-gray-700">Jenis
                                        Kelamin</label>
                                    <select name="gender" id="gender"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>
                                        <option value="">-- Pilih --</option>
                                        <option value="l"
                                            {{ old('gender', $listStudent->gender ?? '') == 'l' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="p"
                                            {{ old('gender', $listStudent->gender ?? '') == 'p' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                </div>


                                {{-- Agama --}}
                                <div>
                                    <label for="religion" class="block mb-2  font-medium text-gray-700">Agama</label>
                                    <select name="religion" id="religion"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>
                                        <option value="">-- Pilih --</option>
                                        <option value="islam"
                                            {{ old('religion', $listStudent->religion ?? '') == 'islam' ? 'selected' : '' }}>
                                            Islam</option>
                                        <option value="kristen"
                                            {{ old('religion', $listStudent->religion ?? '') == 'kristen' ? 'selected' : '' }}>
                                            Kristen</option>
                                        <option value="katolik"
                                            {{ old('religion', $listStudent->religion ?? '') == 'katolik' ? 'selected' : '' }}>
                                            Katolik</option>
                                        <option value="hindu"
                                            {{ old('religion', $listStudent->religion ?? '') == 'hindu' ? 'selected' : '' }}>
                                            Hindu</option>
                                        <option value="buddha"
                                            {{ old('religion', $listStudent->religion ?? '') == 'buddha' ? 'selected' : '' }}>
                                            Buddha</option>
                                        <option value="konghucu"
                                            {{ old('religion', $listStudent->religion ?? '') == 'konghucu' ? 'selected' : '' }}>
                                            Konghucu</option>
                                    </select>
                                </div>


                                {{-- Alamat --}}
                                <div>
                                    <label for="address" class="block mb-2  font-medium text-gray-700">Alamat</label>
                                    <textarea name="address" id="address" rows="2"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                        required>{{ old('address', $listStudent->address ?? '') }}</textarea>
                                </div>


                                {{-- Hobi --}}
                                <div>
                                    <label for="hobbies" class="block mb-2  font-medium text-gray-700">Hobi</label>
                                    <input type="text" name="hobbies" id="hobbies"
                                        value="{{ old('hobbies', $listStudent->hobbies ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                                </div>

                                {{-- Cita-cita --}}
                                <div>
                                    <label for="aspiration"
                                        class="block mb-2  font-medium text-gray-700">Cita-cita</label>
                                    <input type="text" name="aspiration" id="aspiration"
                                        value="{{ old('aspiration', $listStudent->aspiration ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                                </div>

                                {{-- Foto --}}
                                <div>
                                    <label for="images_src" class="block mb-1.5  font-medium text-gray-700">Foto</label>

                                    <div class="flex items-center gap-3">
                                        {{-- Preview foto lama kalau ada --}}
                                        @if (!empty($listStudent->images_src))
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $listStudent->images_src) }}"
                                                    alt="Foto Siswa"
                                                    class="h-16 w-16 object-cover rounded-full border shadow-theme-lg">
                                            </div>
                                        @endif

                                        <input type="file" name="images_src" id="images_src"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">
                                    </div>

                                </div>


                                {{-- Status --}}
                                <div>
                                    <label for=""
                                        class="mb-1.5 block  font-medium text-gray-700 dark:text-gray-400">
                                        Status
                                    </label>
                                    <div class="relative z-20 bg-transparent">
                                        <select name="status"
                                            class="dark:bg-dark-900 shadow-theme-sm focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11  text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                                            <option value=""
                                                class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                                                Pilih status
                                            </option>
                                            <option value="active"
                                                {{ old('status', $listStudent->status ?? '') == 'active' ? 'selected' : '' }}>
                                                Aktif</option>

                                            <option value="inactive"
                                                {{ old('status', $listStudent->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                                Tidak Aktif</option>
                                        </select>
                                        <span
                                            class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                            <svg class="stroke-current" width="20" height="20"
                                                viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>



                                <div>
                                    <p class="text-error-500">* Pastikan semua data siswa sudah benar sebelum
                                        menyimpan.
                                    </p>
                                </div>

                            </div>
                        </x-modal-default>

                        {{-- DELETE STUDENT --}}
                        <x-modal-default id="modal-delete-{{ $listStudent->id }}" title="Hapus Data Siswa"
                            buttonText="Hapus" saveText="Hapus" :showSave="true" buttonType="icon"
                            action="{{ route('admin.student.destroy', $listStudent->id) }}" method="DELETE">
                            <x-slot:icon>
                                {{-- SVG ICON DELETE --}}
                                <svg class="text-error-500" width="20" height="20"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </x-slot:icon>
                            <p>Detail Student</p>
                            <p>{{ $listStudent->name_student }}</p>
                        </x-modal-default>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot name="footer">
            {{ $dataStudent->withQueryString()->links() }}
        </x-slot>
    </x-datatable>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".datepicker-custom", {
                dateFormat: "Y-m-d",
            });
        });
    </script>


@endsection
