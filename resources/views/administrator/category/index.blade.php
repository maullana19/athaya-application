@extends('layouts.app')

@section('title', 'Admin | Kategori Layanan Tagihan')

@section('content')
    <x-datatable :data="$dataCategory" :title="'Data Kategori'" :columns="['NO', 'NAMA KATEGORI', 'KETERANGAN', 'ACTION']">
        {{-- ADD DATA CATEGORY --}}
        <x-slot name="buttonAction">
            <x-modal-default id="modal-add-categories" title="Tambah Kategori" buttonText="+ Kategori" saveText="Simpan"
                :showSave="true" action="{{ route('admin.categories.store') }}" method="POST">

                <div class="p-6 text-theme-xl">
                    <div class="mb-4">
                        <label for="name_category" class="block mb-2 text-sm font-medium text-gray-700">Nama
                            Kategori</label>
                        <input type="text" name="name_category" id="name_category"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                    </div>

                    <div>
                        <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea name="description" id="description" rows="4" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"></textarea>
                    </div>
                </div>

            </x-modal-default>
        </x-slot>
        @foreach ($dataCategory as $index => $listCategory)
            <tr>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $index + 1 }}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $listCategory->name_category }}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $listCategory->description }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">

                    <div class="col-span-3 flex items-center">

                        <div class="flex items-center gap-3">
                            <x-modal-default id="modal-edit-{{ $listCategory->id }}" title="Edit Kategori" buttonText="Edit"
                                saveText="Update" :showSave="true" buttonType="icon"
                                action="{{ route('admin.categories.update', $listCategory->id) }}" method="PUT">
                                <x-slot:icon>
                                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-brand-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </x-slot:icon>
                                <div class="text-theme-xl p-6">
                                    <div class="mb-4">
                                        <label for="name_category_{{ $listCategory->id }}"
                                            class="block mb-2 text-sm font-medium text-gray-700">Nama Kategori</label>
                                        <input type="text" name="name_category"
                                            id="name_category_{{ $listCategory->id }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                            value="{{ $listCategory->name_category }}" required>
                                    </div>

                                    <div>
                                        <label for="description_{{ $listCategory->id }}"
                                            class="block mb-2 text-sm font-medium text-gray-700">Keterangan</label>
                                        <textarea name="description" id="description_{{ $listCategory->id }}" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">{{ $listCategory->description }}</textarea>
                                    </div>
                                </div>

                            </x-modal-default>

                            {{-- Modal Delete --}}
                            <x-modal-default id="modal-delete-{{ $listCategory->id }}" title="Hapus Kategori"
                                buttonText="Hapus" saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                                icon='<svg class="text-error-500 " width="20" height="20"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /> </svg>'
                                action="{{ route('admin.categories.destroy', $listCategory->id) }}" method="DELETE">
                                <div class="text-theme-xl p-6">
                                    <p class="text-error-500">Apakah kamu yakin ingin menghapus kategori
                                        <strong>{{ $listCategory->name_category }}</strong>?
                                    </p>
                                </div>

                            </x-modal-default>

                        </div>
                    </div>
                </td>

            </tr>
        @endforeach
    </x-datatable>
@endsection
