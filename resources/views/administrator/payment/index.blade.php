@extends('layouts.admin')

@section('title', 'Admin - Pembayaran Masuk')

@section('content')

    <x-admin.ui.table :data="$dataManualPayments" :columns="[
        'short_id' => 'ID',
        'transfer_date_formatted' => 'Tgl Transfer',
        'amount_formatted' => 'Nominal Transfer',
        'student_names' => 'Nama Siswa',
        'parent_names' => 'Ortu/Wali',
        'verified_by_name' => 'Diverifikasi Oleh',
        'status_badge' => 'Status',
    ]">
        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <x-admin.ui.buttons variant="success">
                <a href="{{ route('admin.payment.exportExcel') }}">Export Excel</a>
            </x-admin.ui.buttons>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            <x-admin.ui.buttons size="sm" variant="primary"
                @click="$dispatch('open-edit-payment', { id: row.id, amount: row.amount, proof: row.proof, status: row.status, })">
                Lihat / Edit
            </x-admin.ui.buttons>

        </x-slot:actions>

    </x-admin.ui.table>

    {{-- Modal Verify --}}
    <div x-data="{
        modalIsOpen: false,
        paymentId: null,
        paymentAmount: '',
        paymentProof: '',
        paymentStatus: '',
    }"
        @open-edit-payment.window="
        modalIsOpen = true;
        paymentId = $event.detail.id;
        paymentAmount = $event.detail.amount;
        paymentProof = $event.detail.proof;
        paymentStatus = $event.detail.status;
    "
        @close-edit-payment.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen" class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-sm" x-transition.scale>
                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Pembayaran</h2>
                </div>

                <div class="h-96 overflow-y-auto mb-6 border">

                    <template x-if="paymentStatus !== 'verified'">
                        <img :src="`{{ asset('storage/') }}/${paymentProof}`" alt="images-proof" x-model="paymentProof">
                    </template>
                </div>

                <div class="flex justify-between items-center gap-3">
                    <button @click="modalIsOpen = false"
                        class="px-4 py-2 bg-gray-300 rounded-lg border hover:bg-gray-100 transition">
                        Keluar
                    </button>

                    <template x-if="paymentStatus === 'pending'">
                        <div class="flex items-center gap-4">
                            <form :action="`{{ route('admin.payment.reject', ':id') }}`.replace(':id', paymentId)"
                                method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button class="bg-red-500 rounded-lg p-2 text-white w-full" type="submit">Tolak</button>
                            </form>

                            <form :action="`{{ route('admin.payment.verify', ':id') }}`.replace(':id', paymentId)"
                                method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="verified">
                                <button class="bg-green-500 rounded-lg p-2 text-white w-full" type="submit">Terima</button>
                            </form>
                        </div>
                    </template>

                    <template x-if="paymentStatus !== 'pending'">
                        <p class="text-green-500">Sudah Diverifikasi.</p>
                    </template>


                </div>

            </div>
        </div>
    </div>


    {{-- DELETE --}}
    {{-- <div x-data="{
        modalIsOpen: false,
        paymentId: null,
        paymentAmount: '',
    }"
        @open-delete-payment.window="
        modalIsOpen = true;
        paymentId = $event.detail.id;
        paymentAmount = $event.detail.amount;
    "
        @close-delete-payment.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <p class="">Apakah anda yakin ingin menghapus ID : <strong>#INV-</strong><strong
                        x-text="paymentId"></strong>
                    Dengan nominal Pembayaran
                    <strong>Rp.</strong><strong x-text="paymentAmount"></strong>?
                </p>

                <p class="mb-2 text-red-500">Semua data yang berkaitan akan ikut terhapus.</p>

                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.manual-payment.destroy', ':id') }}`.replace(':id', paymentId)"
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
    </div> --}}


@endsection
