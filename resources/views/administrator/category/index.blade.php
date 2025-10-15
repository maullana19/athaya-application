@extends('layouts.admin')

@section('title', 'Admin - Kategory Layanan')

@section('content')

    <x-admin.ui.table :data="$dataCategory" :columns="[
        'name_category' => 'Nama Kategori',
        'description' => 'Keterangan',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons @click="$dispatch('open-create-category')">
                + Data
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            {{-- EDIT --}}
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-category', {
                    id: row.id,
                    name_category: row.name_category,
                    description: row.description,

                })">
                Edit
            </x-admin.ui.buttons>

            {{-- DELETE SELECT --}}
            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-category', { id: row.id, name_category: row.name_category })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE --}}
    <x-admin.ui.modals name="create-category">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Tambah Kategori</h2>
        </div>

        <form method="POST" action="{{ route('admin.category.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-4">
                <x-admin.ui.inputs label="Nama Kategori" name="name_category" />
                <x-admin.ui.inputs label="Keterangan" name="description" />
            </div>

            <div class="flex justify-end gap-4 border-t pt-2">

                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-category')">
                    Batal
                </x-admin.ui.buttons>

                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>

        </form>
    </x-admin.ui.modals>

    {{-- EDIT --}}
    <div x-data="{
        modalIsOpen: false,
        categoryId: null,
        categoryName: '',
        categoryDesc: '',
    }"
        @open-edit-category.window="
        modalIsOpen = true;
        categoryId = $event.detail.id;
        categoryName = $event.detail.name_category;
        categoryDesc = $event.detail.description;
    "
        @close-edit-category.window="modalIsOpen = false;">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto"
                x-transition.scale>

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Data Kategori</h2>
                </div>

                <form :action="`{{ route('admin.category.update', ':id') }}`.replace(':id', categoryId)" method="POST"
                    class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <x-admin.ui.inputs label="Nama Kategori" name="name_category" x-model="categoryName" />
                        <x-admin.ui.inputs label="Keterangan" name="description" x-model="categoryDesc" />

                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">
                        <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-edit-category')">
                            Batal
                        </x-admin.ui.buttons>
                        <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- DELETE --}}
    <div x-data="{
        modalIsOpen: false,
        categoryId: null,
        categoryName: '',
    }"
        @open-delete-category.window="
        modalIsOpen = true;
        categoryId = $event.detail.id;
        categoryName = $event.detail.name_category;
    "
        @close-delete-category.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus pembayaran <strong x-text="categoryName"></strong>?</p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.category.destroy', ':id') }}`.replace(':id', categoryId)"
                        method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>


@endsection
