@extends('layouts.admin')

@section('title', 'Admin - Data Akun Bank')

@section('content')

    <x-admin.ui.table :data="$dataBank" :columns="[
        'bank_name' => 'Nama Bank',
        'account_number' => 'No. Rekening',
        'account_name' => 'A/N',
        'status_badge' => 'Status',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons @click="$dispatch('open-create-bank')">
                + Data
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-bank', {
                    id: row.id,
                    bank_name: row.bank_name,
                    account_name: row.account_name,
                    account_number: row.account_number,
                    status: row.status,

                })">
                Edit
            </x-admin.ui.buttons>

            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-bank', { id: row.id, bank_name: row.bank_name, account_name: row.account_name })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE BANK --}}
    <x-admin.ui.modals name="create-bank">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Tambah Data Bank Transfer</h2>
        </div>


        <form method="POST" action="{{ route('admin.bank.store') }}">
            @csrf

            <input type="hidden" name="status" value="active" />

            <div class="flex flex-col gap-4 mb-4">
                <x-admin.ui.inputs label="Nama Bank" name="bank_name" />
                <x-admin.ui.inputs label="No. Rekening" name="account_number" maxlength="16" />
                <x-admin.ui.inputs label="Nama Pemilik Bank" name="account_name" />
            </div>

            <div class="flex justify-end gap-4 border-t pt-2">
                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-bank')">
                    Batal
                </x-admin.ui.buttons>
                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>
        </form>
    </x-admin.ui.modals>

    {{-- EDIT BANK --}}
    <div x-data="{
        modalIsOpen: false,
        bankId: null,
        bankName: '',
        accountNumber: '',
        accountName: '',
        bankStatus: '',

    }"
        @open-edit-bank.window="
        modalIsOpen = true;
        bankId = $event.detail.id;
        bankStatus = $event.detail.status;
    "
        @close-edit-bank.window="modalIsOpen = false;">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto"
                x-transition.scale>

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Ubah Status Bank</h2>
                </div>

                <form :action="`{{ route('admin.bank.update', ':id') }}`.replace(':id', bankId)" method="POST"
                    class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <x-admin.ui.input-select label="Status" name="status" options="" :options="[
                            'active' => 'Aktif',
                            'inactive' => 'Non Aktif',
                        ]"
                            selected="bankStatus" x-model="bankStatus" />
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">
                        <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-edit-bank')">
                            Batal
                        </x-admin.ui.buttons>
                        <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- DELETE BANK --}}
    <div x-data="{
        modalIsOpen: false,
        bankId: null,
        bankName: '',
        bankAccount: '',
    }"
        @open-delete-bank.window="
        modalIsOpen = true;
        bankId = $event.detail.id;
        bankName = $event.detail.bank_name;
        bankAccount = $event.detail.account_name;
    "
        @close-delete-bank.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus Akun bank <strong class="text-red-500"
                        x-text="bankName"></strong>?</p>
                <p>A/N <strong class="text-red-500" x-text="bankAccount"></strong></p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.bank.destroy', ':id') }}`.replace(':id', bankId)" method="POST">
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
