@extends('layouts.app')

@section('title', 'Admin | Data Pengguna')

@section('content')
    <x-datatable :data="$dataUsers" :title="'Data Pengguna'" :columns="['NO', 'NAMA ORTU/WALI', 'EMAIL ORTU/WALI', 'TGL BERGABUNG', 'ACTION']">
        <x-slot name="buttonExport">
            <a href="{{ route('admin.user.export') }}">
                <x-button-primary variant="secondary">Export </x-button-primary>
            </a>
        </x-slot>
        @foreach ($dataUsers as $listUsers)
            <tr>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $loop->iteration + ($dataUsers->currentPage() - 1) * $dataUsers->perPage() }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">
                    {{ $listUsers->name }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">

                    {{ $listUsers->email }}
                </td>
                <td class="py-3 pr-5 text-theme-sm dark:text-white">

                    {{ \Carbon\Carbon::parse(trim($listUsers->created_at))->format('d/m/Y') }}
                </td>

                <td class="py-3 pr-5 ">

                    <div class="flex items-center gap-3">

                        {{-- Modal Delete --}}
                        <x-modal-default id="modal-delete-{{ $listUsers->id }}" title="Hapus Akun" buttonText="Hapus"
                            saveText="Ya, Hapus" :showSave="true"
                            action="{{ route('admin.user.destroy', $listUsers->id) }}" method="DELETE">
                            <div class="p-6 text-theme-xl">
                                <p> <span class="text-error-500">Peringatan!</span> , Apakah anda yakin ingin menghapus data
                                    USER/Ortu/Wali
                                    :
                                    <strong class="text-error-500">{{ $listUsers->name }}</strong>?
                                </p>
                                <p>Setelah akun dihapus, seluruh data termasuk transaksi dan data lainnya akan ikut
                                    hilang.
                                </p>
                                <p>Pastikan data sebelumnya disimpan atau diexport terlebih dahulu</p>
                            </div>

                        </x-modal-default>
                    </div>

                </td>
            </tr>
        @endforeach

        <x-slot name="footer">
            {{ $dataUsers->links() }}
        </x-slot>
    </x-datatable>
@endsection
