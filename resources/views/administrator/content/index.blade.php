@extends('layouts.app')

@section('title', 'Admin | Content Management')

@section('content')

    {{-- CATEGORY --}}
    <div class="mb-6">
        <x-datatable :data="$dataPostCategory" :title="'Konten Kategori'" :columns="['NO', 'NAMA KATEGORI', 'SLUG', 'ACTION']">
            {{-- Add Data Category Content --}}
            <x-slot name="buttonAction">
                <x-modal-default id="modal-add-category-post" title="Tambah Kategori" buttonText="+ Kategori Post"
                    saveText="Simpan" :showSave="true" action="{{ route('admin.category-post.addCategoryPost') }}"
                    method="POST">

                    <div class="p-6">
                        <div class="mb-4">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama Kategori</label>
                            <input type="text" name="name" id="name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                required>
                        </div>

                        <div>
                            <label for="slug" class="block mb-2 text-sm font-medium text-gray-700">
                                Slug
                            </label>
                            <textarea name="slug" id="slug" rows="4" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"></textarea>
                        </div>
                    </div>

                </x-modal-default>
            </x-slot>

            @foreach ($dataPostCategory as $index => $listPostCategory)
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
                                    {{ $listPostCategory->name }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 pr-5 sm:pr-5">
                        <div class="col-span-3 flex items-center">
                            <div class="flex items-center gap-3">
                                <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                    {{ $listPostCategory->slug }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="py-3 pr-5 sm:pr-5">
                        <div class="col-span-3 flex items-center">
                            <div class="flex items-center gap-3">

                                <x-modal-default id="modal-edit-#" title="Edit Kategori" buttonText="Edit" saveText="Update"
                                    :showSave="true" buttonType="icon" action="#" method="PUT">
                                    <x-slot:icon>
                                        <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="text-brand-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </x-slot:icon>
                                    <div class="mb-4">
                                        <label for="name_category_{{ $listPostCategory->id }}"
                                            class="block mb-2 text-sm font-medium text-gray-700">Nama Kategori</label>
                                        <input type="text" name="name_category"
                                            id="name_category_{{ $listPostCategory->id }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                            value="{{ $listPostCategory->name_category }}" required>
                                    </div>

                                    <div>
                                        <label for="description_{{ $listPostCategory->id }}"
                                            class="block mb-2 text-sm font-medium text-gray-700">Keterangan</label>
                                        <textarea name="description" id="description_{{ $listPostCategory->id }}" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">{{ $listPostCategory->description }}</textarea>
                                    </div>
                                </x-modal-default>

                                {{-- Modal Delete --}}
                                <x-modal-default id="modal-delete-{{ $listPostCategory->id }}" title="Hapus Kategori"
                                    buttonText="Hapus" saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                                    icon='<svg class="text-error-500 " width="20" height="20"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /> </svg>'
                                    action="#" method="DELETE">
                                    <p class="text-bg-danger">Apakah kamu yakin ingin menghapus kategori
                                        <strong>{{ $listPostCategory->name_category }}</strong>?
                                    </p>
                                </x-modal-default>
                            </div>
                        </div>
                    </td>

                </tr>
            @endforeach
        </x-datatable>
    </div>

    {{-- CONTENT POST --}}
    <x-datatable :data="$dataPost" :title="'Data Content'" :columns="['NO', 'JUDUL', 'ISI CONTENT', 'TGL POST', 'FOTO/GAMBAR', 'DIUPDATE TGL', 'ACTION']">
        {{-- Add Data Content --}}
        <x-slot name="buttonAction">
            <x-modal-default id="modal-add-content" title="Tambah Konten" buttonText="+ Content" saveText="Simpan"
                :showSave="true" action="{{ route('admin.content.store') }}" method="POST" enctype="multipart/form-data">

                <div class="p-6 mt-6 h-[372px] overflow-y-auto text-theme-xl">

                    <div class="mb-4">
                        <label class="block mb-2 font-medium text-gray-800 dark:text-gray-400">
                            Pilih Category Post
                        </label>

                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                            <select name="category_post"
                                class="dark:bg-dark-900 focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800
                                        h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4
                                        py-2.5 pr-11 text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden
                                        dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                :class="isOptionSelected && 'text-gray-800'" @change="isOptionSelected = true">

                                {{-- Placeholder --}}
                                <option value="">Pilih kategori</option>

                                {{-- Looping kategori --}}
                                @foreach ($dataPostCategory as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Icon dropdown --}}
                            <span
                                class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>

                    </div>

                    <div class="mb-4">
                        <label for="title" class="block mb-2 font-medium text-gray-800 dark:text-gray-400">Judul Post
                            <span class="text-theme-sm">(*max panjang
                                karakter 255 huruf)</span> </label>
                        <input type="text" name="title" id="title"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="block mb-2 font-medium text-gray-800 dark:text-gray-400">URL
                            post</label>
                        <input type="text" name="slug" id="slug"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="block mb-2 font-medium text-gray-800 dark:text-gray-400">Isi
                            Content</label>
                        <textarea name="content" id="content" rows="4" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"></textarea>
                    </div>


                    <div>
                        <label class="mb-1.5 block font-medium text-gray-700 dark:text-gray-400">
                            Upload Foto
                        </label>
                        <input type="file" name="thumbnail"
                            class="focus:border-ring-brand-300 shadow-theme-xs focus:file:ring-brand-300 h-11 w-full overflow-hidden rounded-lg border border-gray-300 bg-transparent text-gray-500 transition-colors file:mr-5 file:border-collapse file:cursor-pointer file:rounded-l-lg file:border-0 file:border-r file:border-solid file:border-gray-200 file:bg-gray-50 file:py-3 file:pr-3 file:pl-3.5 file:text-sm file:text-gray-700 placeholder:text-gray-400 hover:file:bg-gray-100 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:text-white/90 dark:file:border-gray-800 dark:file:bg-white/[0.03] dark:file:text-gray-400 dark:placeholder:text-gray-400" />
                    </div>
                </div>

            </x-modal-default>
        </x-slot>

        @foreach ($dataPost as $index => $listPost)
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
                                {{ \Illuminate\Support\Str::limit($listPost->title, 100, '...') }}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400 ">
                                {{ \Illuminate\Support\Str::limit($listPost->content, 100, '...') }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <a href="{{ asset('storage/' . $listPost->thumbnail) }}" target="__blank">
                        <img src="{{ asset('storage/' . $listPost->thumbnail) }}"
                            class="h-12 w-12 text-theme-sm text-gray-700 dark:text-gray-400" />
                    </a>


                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400 ">
                                {{ $listPost->created_at }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400 ">
                                {{ $listPost->updated_at }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">

                            <x-modal-default id="modal-edit-#" title="Edit Kategori" buttonText="Edit" saveText="Update"
                                :showSave="true" buttonType="icon"
                                action="{{ route('admin.content.update', $listPost->id) }}" method="PUT">
                                <x-slot:icon>
                                    <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        class="text-brand-500">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </x-slot:icon>

                                <div class="p-6 mt-6 h-[372px] overflow-y-auto text-theme-xl">

                                    <div class="mb-4">
                                        <label class="block mb-2 font-medium text-gray-800 dark:text-gray-400">
                                            Pilih Category Post
                                        </label>

                                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                                            <select name="category_post"
                                                class="dark:bg-dark-900 focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800
                                                    h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4
                                                    py-2.5 pr-11 text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden
                                                    dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                                :class="isOptionSelected && 'text-gray-800'"
                                                @change="isOptionSelected = true">

                                                {{-- Placeholder --}}
                                                <option value="">Pilih kategori</option>

                                                {{-- Looping kategori --}}
                                                @foreach ($dataPostCategory as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $listPost->category_post == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>


                                            {{-- Icon dropdown --}}
                                            <span
                                                class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                                <svg class="stroke-current" width="20" height="20"
                                                    viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </div>

                                    </div>

                                    <div class="mb-4">
                                        <label for="title"
                                            class="block mb-2 font-medium text-gray-800 dark:text-gray-400">Judul Post
                                            <span class="text-theme-sm">(*max panjang
                                                karakter 255 huruf)</span> </label>
                                        <input type="text" name="title" id="title"
                                            value="{{ $listPost->title }}"
                                            class="w-full px-3 py-2 border text-gray-800 border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                            required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="slug"
                                            class="block mb-2 font-medium text-gray-800 dark:text-gray-400">URL
                                            post</label>
                                        <input type="text" name="slug" id="slug"
                                            value="{{ $listPost->slug }}"
                                            class="w-full px-3 py-2 border text-gray-800 border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300"
                                            required>
                                    </div>

                                    <div>
                                        <label for="content"
                                            class="block mb-2 font-medium text-gray-800 dark:text-gray-400">Isi
                                            Content</label>
                                        <textarea name="content" id="content" rows="4" required
                                            class="w-full px-3 py-2 border text-gray-800 border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-brand-300">{{ old('content', $listPost->content) }}</textarea>

                                    </div>
                                </div>
                            </x-modal-default>
                            {{-- Modal Delete --}}
                            <x-modal-default id="modal-delete-{{ $listPost->id }}" title="Hapus Post" buttonText="Hapus"
                                saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                                icon='<svg class="text-error-500 " width="20" height="20"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /> </svg>'
                                action="{{ route('admin.content.destroy', $listPost->id) }}" method="DELETE">
                                <p class="text-bg-danger">Apakah kamu yakin ingin menghapus kategori
                                    <strong>{{ $listPost->title }}</strong>?
                                </p>
                            </x-modal-default>
                        </div>
                    </div>
                </td>

            </tr>
        @endforeach
    </x-datatable>
@endsection
