@extends('layouts.app')

@section('title', 'Admin | Layanan Pembayaran')

@section('content')
    {{-- DATATABLE SERVICE --}}
    <x-datatable :title="'Data Layanan Pembayaran'" :columns="['NO', 'NAMA PEMBAYARAN', 'KATEGORI', 'TGL AWAL', 'TGL AKHIR', 'NOM. UTAMA', 'STATUS', 'ACTION']">
        <x-slot name="buttonAction">
            <x-modal-default id="modal-add-service" title="Buat Layanan Pembayaran" buttonText="+ Pembayaran" saveText="Simpan"
                :showSave="true" action="{{ route('admin.service.store') }}" method="POST">

                <input type="hidden" name="is_active" value="inactive">

                <div class="p-4 grid sm:grid-cols-1 xl:grid-cols-2 gap-6 text-theme-xl">

                    <div>
                        <label class="mb-1.5 block  dark:text-gray-400">
                            Masukan nama pembayaran
                        </label>
                        <div class="relative">
                            <input type="text" name="name_service"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                required />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block  dark:text-gray-400">
                            Nominal Pembayaran Utama.
                        </label>
                        <div class="relative">
                            <span
                                class="absolute top-1/2 left-0 -translate-y-1/2 border-r border-gray-200 px-3.5 py-3 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                                Rp
                            </span>
                            <input type="number" placeholder="cth 500000" name="price"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pl-[62px] text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block  dark:text-gray-400">
                            Pilih Category
                        </label>
                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                            <select name="categories_id"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                                @change="isOptionSelected = true">
                                <option value="" class=" dark:bg-gray-900 dark:text-gray-400">
                                    Pilih kategory
                                </option>
                                @foreach ($dataCategory as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name_category }}
                                    </option>
                                @endforeach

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
                    </div>

                    <div>
                        <label class="mb-1.5 block  font-medium  dark:text-gray-400">
                            Pilih periode awal & akhir
                        </label>

                        <div class="relative">
                            <input type="text" name="date_range" id="date_range"
                                class="datepicker h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-800"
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
                </div>
            </x-modal-default>
        </x-slot>

        @forelse ($dataService as $listService)
            <tr>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">

                    {{ $loop->iteration + ($dataService->currentPage() - 1) * $dataService->perPage() }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listService->name_service }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listService->category->name_category }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ \Carbon\Carbon::parse(trim($listService->start_date))->format('d/m/Y') }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ \Carbon\Carbon::parse(trim($listService->end_date))->format('d/m/Y') }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ 'Rp ' . number_format($listService->price, 0, ',', '.') }}
                </td>
                <td class="py-3 pr-5">
                    <div class="flex items-center gap-2">
                        <span
                            class="h-2 w-2 rounded-full {{ $listService->is_active === 'active' ? 'bg-success-500' : 'bg-error-500' }}">
                        </span>
                        <span
                            class="text-theme-sm {{ $listService->is_active === 'active' ? 'text-success-500' : 'text-error-500' }}">
                            {{ $listService->is_active === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </td>

                {{-- ACTION BUTTON --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">

                    <div class="flex items-center gap-3">

                        {{-- UPDATE SERVICE --}}
                        <x-modal-default id="modal-edit-{{ $listService->id }}" title="Ubah Pembayaran Layanan"
                            buttonText="Edit" saveText="Update" :showSave="true" buttonType="icon"
                            action="{{ route('admin.service.update', $listService->id) }}" method="PUT">
                            <x-slot:icon>
                                <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-brand-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </x-slot:icon>

                            <div class="p-4 grid sm:grid-cols-1 xl:grid-cols-2 gap-6 text-theme-xl">

                                <div>
                                    <label class="mb-1.5 block  dark:text-gray-400">
                                        Masukan nama pembayaran
                                    </label>
                                    <div class="relative">
                                        <input type="text" name="name_service"
                                            value="{{ old('name_service', $listService->name_service) }}"
                                            class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block  dark:text-gray-400">
                                        Masukan Harga Pembayaran
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute top-1/2 left-0 -translate-y-1/2 border-r border-gray-200 px-3.5 py-3 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                                            Rp
                                        </span>
                                        <input type="number" placeholder="cth 500000" name="price"
                                            value="{{ old('price', $listService->price) }}"
                                            class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pl-[62px] text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block  dark:text-gray-400">
                                        Pilih Category
                                    </label>
                                    <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                                        <select name="categories_id" value="{{ $listService->category->categories_id }}"
                                            class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                            :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                                            @change="isOptionSelected = true">
                                            <option value="" class=" dark:bg-gray-900 dark:text-gray-400">
                                                Pilih kategory
                                            </option>
                                            @foreach ($dataCategory as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('categories_id', $listService->categories_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name_category }}
                                                </option>
                                            @endforeach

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
                                    <label class="mb-1.5 block text-sm font-medium text-error-500  dark:text-gray-400">
                                        Pilih Kembali periode awal & akhir, setelah status akan diupdate!
                                    </label>

                                    <div class="relative">
                                        <input type="text" name="date_range" id="date_range"
                                            value="{{ $listService->date_range }}"
                                            class="datepicker h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800"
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

                                <div>
                                    <label class="mb-1.5 block  dark:text-gray-400">
                                        Pilih Status
                                    </label>
                                    <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                                        <select name="is_active"
                                            class="dark:bg-dark-900 focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                            :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                                            @change="isOptionSelected = true">
                                            <option value="">Pilih Status</option>
                                            <option value="active"
                                                {{ old('is_active', $listService->is_active) == 'active' ? 'selected' : '' }}>
                                                Aktif</option>
                                            <option value="inactive"
                                                {{ old('is_active', $listService->is_active) == 'inactive' ? 'selected' : '' }}>
                                                Non Aktifkan</option>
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

                                <div class="p-4">
                                    <p>*Pastikan data yang diubah sudah benar. <br /> Cek kembali semua data dari nama
                                        hingga
                                        nominal
                                        karena,
                                        saat status sudah <span class="text-success-500 font-semibold">Aktif</span>
                                        pembayaran
                                        tagihan pun akan aktif</p>
                                </div>
                            </div>

                        </x-modal-default>

                        {{-- DELETE MODAL SERVICE --}}
                        <x-modal-default id="modal-delete-{{ $listService->id }}" title="Hapus Layanan Pembayaran"
                            buttonText="Hapus" saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                            action="{{ route('admin.service.destroy', $listService->id) }}" method="DELETE">
                            {{-- SVG ICON DELETE --}}
                            <x-slot:icon>
                                <svg class="text-error-500" width="20" height="20"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>

                            </x-slot:icon>

                            <div class="p-6 text-theme-xl">
                                <p>Peringatan !!</p>
                                <p>Apakah kamu yakin ingin menghapus
                                    <strong class="text-error-500">{{ $listService->name_service }}</strong> ?
                                </p>
                            </div>

                        </x-modal-default>
                    </div>

                </td>
            </tr>
        @empty
            <tr>
                <td>Tidak ada data layanan tersedia.</td>
            </tr>
        @endforelse


    </x-datatable>
@endsection
