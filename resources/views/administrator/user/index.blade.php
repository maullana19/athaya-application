@extends('layouts.admin')

@section('title', 'Admin - Data User/Pengguna')

@section('content')

    <x-admin.ui.table :data="$dataUsers" :columns="[
        'name' => 'Nama User/Ortu',
        'email' => 'Email',
        'email_verified_at_formatted' => 'Tgl Verifikasi',
        'role' => 'Role',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons variant="success">
                <a href="{{ route('admin.user.exportExcel') }}">Export Excel</a>
            </x-admin.ui.buttons>

            <x-admin.ui.buttons variant="danger">
                <a href="#">Hapus Semua</a>
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>

            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-user', { id: row.id, name: row.name })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>


    <div x-data="{
        modalIsOpen: false,
        userId: null,
        userName: '',
    }"
        @open-delete-user.window="
        modalIsOpen = true;
        userId = $event.detail.id;
        userName = $event.detail.name;
    "
        @close-delete-user.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus Ortu/Wali : <strong x-text="userName"></strong>?</p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.user.destroy', ':id') }}`.replace(':id', userId)" method="POST">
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
