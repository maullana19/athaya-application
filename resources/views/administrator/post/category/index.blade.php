@extends('layouts.admin')

@section('title', 'Admin | Kategori Posting')

@section('content')

    <x-admin.ui.table :data="$dataPostCategories" :columns="[
        'name' => 'Judul',
        'slug' => 'Slug URL',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons @click="$dispatch('open-create-category-post')">
                + Data
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>

            {{-- DELETE SELECT --}}
            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-category', { id: row.id, name: row.name, slug: row.slug })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE --}}
    <x-admin.ui.modals name="create-category-post">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Tambah Kategori Posting</h2>
        </div>

        <form method="POST" action="{{ route('admin.post-category.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-4">
                <x-admin.ui.inputs label="Nama Kategori Post" name="name" />
                <x-admin.ui.inputs label="Slug URL" name="slug" />
            </div>

            <div class="flex justify-end gap-4 border-t pt-2">

                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-category-post')">
                    Batal
                </x-admin.ui.buttons>

                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>

        </form>
    </x-admin.ui.modals>

    {{-- DELETE --}}
    <div x-data="{
        modalIsOpen: false,
        categoryPostId: null,
        categoryPostName: '',
        categoryPostSlug: '',
    }"
        @open-delete-category.window="
        modalIsOpen = true;
        categoryPostId = $event.detail.id;
        categoryPostName = $event.detail.name;
        categoryPostSlug = $event.detail.slug;
    "
        @close-delete-category.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus pembayaran <strong x-text="categoryPostName"></strong>?
                </p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.post-category.destroy', ':id') }}`.replace(':id', categoryPostId)"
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
