@extends('layouts.app')

@section('title', 'Admin | Data Pembayaran')

@section('content')
    <x-datatable :data="$payments" :title="'Data Pembayaran'" :columns="[
        'NO',
        'NOMINAL TF',
        'TGL TRANSFER',
        'STATUS',
        'BUKTI FOTO',
        'PEMBAYARAN',
        'NAMA SISWA',
        'DIVERIF OLEH',
        'ACTION',
    ]">

        <x-slot name="buttonDeleteAll">
            <form action="{{ route('admin.payment.destroyAll') }}" method="POST"
                onsubmit="return confirm('Yakin hapus semua Data Pembayaran?, Silahkan export terlebih dahulu agar data lama tersimpan.')">
                @csrf
                @method('DELETE')
                <x-button-primary type="submit" variant="danger">Hapus Semua</x-button-primary>
            </form>
        </x-slot>
        <x-slot name="buttonExport">
            <a href="{{ route('admin.payment.export') }}">
                <x-button-primary variant="secondary">Export </x-button-primary>
            </a>
        </x-slot>

        @foreach ($payments as $index => $listPayment)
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
                                {{ $listPayment->amount ? 'Rp ' . number_format($listPayment->amount, 0, ',', '.') : 'No Data' }}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $listPayment->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </td>
                {{-- KOLOM STATUS BARU --}}
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            @if ($listPayment->status === 'verified')
                                <span class="px-2 py-1 rounded-lg bg-success-50 text-success-500 text-xs font-semibold">
                                    ✓ Verified
                                </span>
                            @elseif ($listPayment->status === 'pending')
                                <span class="px-2 py-1 rounded-lg bg-warning-50 text-warning-500 text-xs font-semibold">
                                    ⏳ Pending
                                </span>
                            @elseif ($listPayment->status === 'rejected')
                                <span class="px-2 py-1 rounded-lg bg-error-50 text-error-500 text-xs font-semibold">
                                    ❌ Rejected
                                </span>
                            @else
                                <span class="px-2 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-semibold">
                                    {{ $listPayment->status }}
                                </span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3 border">
                            @if ($listPayment->proof)
                                <a href="{{ asset('storage/' . $listPayment->proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $listPayment->proof) }}" alt="Bukti Transfer"
                                        class="w-16 h-16 object-cover rounded shadow-lg">
                                </a>
                            @else
                                <p class="text-gray-500">Tidak ada bukti foto.</p>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ \Illuminate\Support\Str::limit($listPayment->bill->service->name_service, 35, '...') }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $listPayment->bill->student->name_student }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            <p class="text-theme-sm text-gray-700 dark:text-gray-400">
                                {{ $listPayment->verifiedBy ? $listPayment->verifiedBy->name : 'Belum diverifikasi' }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="py-3 pr-5 sm:pr-5">
                    <div class="col-span-3 flex items-center">
                        <div class="flex items-center gap-3">
                            @if ($listPayment->status === 'pending')
                                <form action="{{ route('admin.payment.updateStatus', $listPayment->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="verified">
                                    <button type="submit"
                                        class="px-2 py-1 bg-success-500 text-white rounded">Setujui</button>
                                </form>
                                <form action="{{ route('admin.payment.updateStatus', $listPayment->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="px-2 py-1 bg-error-500 text-white rounded">Tolak</button>
                                </form>
                            @else
                                <span class="text-gray-500">Sudah diverifikasi</span>
                            @endif

                            {{-- Modal Delete --}}
                            <x-modal-default id="modal-delete-{{ $listPayment->id }}" title="Hapus Pembayaran"
                                buttonText="Hapus" saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                                icon='<svg class="text-error-500 " width="20" height="20"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"> <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /> </svg>'
                                action="{{ route('admin.payment.destroy', $listPayment->id) }}" method="DELETE">
                                <p class="text-bg-danger">Apakah kamu yakin ingin menghapus data pembayaran
                                    <strong>{{ $listPayment->bill->student->name_student }}</strong>?
                                </p>
                            </x-modal-default>
                        </div>
                    </div>
                </td>

            </tr>
        @endforeach
    </x-datatable>
@endsection
