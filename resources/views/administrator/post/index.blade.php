@extends('layouts.admin')

@section('title', 'Admin | Posting')

@section('content')

    <x-admin.ui.table :data="$dataPosts" :columns="[
        'title' => 'Judul',
        'slug' => 'Slug',
        'category_post_name' => 'Kategori',
        'short_content' => 'Isi Post',
        'published_at' => 'Tgl Posting',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons @click="$dispatch('open-create-post')">
                + Data
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            {{-- EDIT --}}
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-post', {
                    id: row.id,
                    title: row.title,
                    slug: row.slug,
                    content: row.content,
                    thumbnail: row.thumbnail,
                    published_at: row.published_at,
                    category_post: row.category_posting?.id
                })">
                Edit
            </x-admin.ui.buttons>

            {{-- DELETE SELECT --}}
            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-post', { id: row.id, title: row.title })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE --}}
    <x-admin.ui.modals name="create-post">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Buat postingan Informasi/Pengumuman.</h2>
        </div>

        <form method="POST" action="{{ route('admin.post.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="createCategoryId" class="block mb-2 text-sm font-medium text-gray-700">Kategori Post</label>
                <select name="category_post" placeholder="Pilih kategori" id="createCategoryId" autocomplete="off">
                    <option value="">Pilih kategori</option>
                    @foreach ($dataCategory as $itemCategory)
                        <option value="{{ $itemCategory->id }}">
                            {{ $itemCategory->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 gap-4 mb-4">

                <x-admin.ui.inputs label="Judul" placeholder="*max 255 karakter" name="title" />

            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <x-admin.ui.inputs label="Slug Judul" name="slug" placeholder="cth : ini-adalah-judul" />
                <x-admin.ui.inputs type="date" label="Tanggal Post" name="published_at" />
            </div>

            <div class="grid grid-cols-1 mb-4">
                <x-admin.ui.input-area placeholder="Tulis isi post (max: 2500 karakter)" name="content" id="content"
                    cols="2" rows="4" />
            </div>

            <div class="grid grid-cols-1 mb-4">
                <x-admin.ui.input-files label="Upload Gambar/Foto" name="thumbnail" accept="image/*"
                    hint="PNG, JPG, JPEG, Max: 2MB" />
            </div>

            <div class="flex justify-end gap-4 border-t pt-2">

                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-post')">
                    Batal
                </x-admin.ui.buttons>

                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>

        </form>
    </x-admin.ui.modals>

    {{-- EDIT --}}
    <div x-data="{
        modalIsOpen: false,
        postId: null,
        postTitle: '',
        postSlug: '',
        postContent: '',
        postImg: '',
        postPublish: '',
        postCategory: '',
    }"
        @open-edit-post.window="
        modalIsOpen = true;
        postId = $event.detail.id;
        postTitle = $event.detail.title;
        postSlug = $event.detail.slug;
        postContent = $event.detail.content;
        postImg = $event.detail.thumbnail;
        postPublish = $event.detail.published_at;
        postCategory = String($event.detail.category_post);
    "
        @close-edit-post.window="modalIsOpen = false">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto"
                x-transition.scale>

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Postingan Informasi</h2>
                </div>

                <form :action="`{{ route('admin.post.update', ':id') }}`.replace(':id', postId)" method="POST"
                    enctype="multipart/form-data" class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="editCategoryId" class="block mb-2 text-sm font-medium text-gray-700">
                            Kategori Post
                        </label>
                        <select name="category_post" id="editCategoryId" x-model="postCategory" autocomplete="off">
                            <option value="">Pilih kategori</option>
                            @foreach ($dataCategory as $itemCategory)
                                <option value="{{ $itemCategory->id }}">
                                    {{ $itemCategory->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 mb-4">
                        <x-admin.ui.inputs label="Judul" name="title" x-model="postTitle"
                            placeholder="*max 255 karakter" />
                    </div>


                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <x-admin.ui.inputs label="Slug Judul" name="slug" x-model="postSlug"
                            placeholder="cth : ini-adalah-judul" />

                        <x-admin.ui.inputs type="date" label="Tanggal Post" name="published_at" x-model="postPublish" />
                    </div>

                    <div class="grid grid-cols-1 mb-4">
                        <x-admin.ui.input-area name="content" id="content" x-model="postContent"
                            placeholder="Tulis isi post (max: 2500 karakter)" rows="4" />
                    </div>

                    <div class="grid grid-cols-2 mb-4">
                        <!-- Preview Foto Lama -->
                        <template x-if="postImg">
                            <div class="mt-3">
                                <p class="text-sm text-gray-600 mb-1">Foto saat ini:</p>
                                <img :src="postImg" alt="Thumbnail lama"
                                    class="w-40 h-40 object-cover rounded border border-gray-300" />
                            </div>
                        </template>

                        <x-admin.ui.input-files label="Upload Gambar/Foto" name="thumbnail" accept="image/*"
                            hint="PNG, JPG, JPEG, Max: 2MB" x-model="postImg" />
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">
                        <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-edit-post')">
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
        postId: null,
        postTitle: '',
    }"
        @open-delete-post.window="
        modalIsOpen = true;
        postId = $event.detail.id;
        postTitle = $event.detail.title;
    "
        @close-delete-post.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus data Post : <strong x-text="postTitle"></strong>?</p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.post.destroy', ':id') }}`.replace(':id', postId)" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>


@endsection


@push('scripts')
    <script type="module">
        new TomSelect("#createCategoryId", {
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });

        new TomSelect("#editCategoryId", {
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    </script>
@endpush
