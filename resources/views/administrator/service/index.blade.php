@extends('layouts.admin')

@section('title', 'Admin - Layanan Pembayaran')

@section('content')

    <x-admin.ui.table :data="$dataService" :columns="[
        'name_service' => 'Nama Layanan',
        'rupiah_formatted' => 'Nominal',
        'category_name' => 'Kategori',
        'created_at_formatted' => 'Tgl Dibuat',
        'status_badge' => 'Status',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons @click="$dispatch('open-create-service')">
                + Data Pembayaran
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            {{-- EDIT --}}
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-service', {
                    id: row.id,
                    name_service: row.name_service,
                    categories_id: row.categories_id,
                    price: row.price,
                    start_date: row.start_date,
                    end_date: row.end_date,
                    is_active: row.is_active,
                })">
                Edit
            </x-admin.ui.buttons>

            {{-- DELETE SELECT --}}
            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-service', { id: row.id, name_service: row.name_service })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE SERVICE --}}
    <x-admin.ui.modals name="create-service">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Tambah Data Layanan Pembayaran</h2>
        </div>

        <form method="POST" action="{{ route('admin.service.store') }}">
            @csrf

            <input type="hidden" name="is_active" value="active" />

            <div class="grid grid-cols-1 mb-4">
                <div>
                    <label for="select-service" class="mb-2 font-semibold text-gray-700">Kategori</label>
                    <select name="categories_id" id="select-service" placeholder="Pilih kategori..." autocomplete="off">
                        <option value="">Pilih kategori</option>
                        @foreach ($dataCategory as $itemCategory)
                            <option value="{{ $itemCategory->id }}">
                                {{ $itemCategory->name_category }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">



                <x-admin.ui.inputs label="Nama Layanan" name="name_service" />
                <x-admin.ui.inputs label="Nominal" type="number" name="price" />
            </div>

            <div class="flex justify-end gap-4 border-t pt-2">
                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-service')">
                    Batal
                </x-admin.ui.buttons>
                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>
        </form>
    </x-admin.ui.modals>

    {{-- EDIT --}}
    <div x-data="{
        modalIsOpen: false,
        serviceId: null,
        serviceName: '',
        serviceCategory: '',
        servicePrice: '',
        serviceStatus: '',
    }"
        @open-edit-service.window="
        modalIsOpen = true;
        serviceId = $event.detail.id;
        serviceName = $event.detail.name_service;
        serviceCategory = $event.detail.categories_id;
        servicePrice = $event.detail.price;
        serviceStatus = $event.detail.is_active;
    "
        @close-edit-service.window="modalIsOpen = false;">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto"
                x-transition.scale>

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Data Layanan</h2>
                </div>

                <form :action="`{{ route('admin.service.update', ':id') }}`.replace(':id', serviceId)" method="POST"
                    class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <x-admin.ui.input-select label="Kategori" name="categories_id" :options="$dataCategory->pluck('name_category', 'id')"
                            selected="serviceCategory" x-model="serviceCategory" disabled />
                        <input type="hidden" name="categories_id" :value="serviceCategory">
                        <x-admin.ui.inputs label="Nama Layanan" name="name_service" x-model="serviceName" />
                        <x-admin.ui.inputs label="Nominal" type="number" name="price" x-model="servicePrice" />
                        <x-admin.ui.input-select label="Status Pembayaran" name="is_active" :options="[
                            'active' => 'Aktif',
                            'inactive' => 'Non Aktif',
                        ]"
                            selected="serviceStatus" x-model="serviceStatus" />

                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">
                        <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-edit-service')">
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
        serviceId: null,
        serviceName: '',
    }"
        @open-delete-service.window="
        modalIsOpen = true;
        serviceId = $event.detail.id;
        serviceName = $event.detail.name_service;
    "
        @close-delete-service.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus pembayaran <strong x-text="serviceName"></strong>?</p>

                <p class="mb-2">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.service.destroy', ':id') }}`.replace(':id', serviceId)" method="POST">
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

@once
    @push('scripts')
        <script type="module">
            new TomSelect("#select-service", {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        </script>
    @endpush
@endonce
