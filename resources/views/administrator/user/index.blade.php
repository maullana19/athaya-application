@extends('layouts.app')

@section('title', 'Admin | Data Pengguna')

@section('content')
    <x-datatable :data="$dataUsers" :title="'Data Pengguna'" :columns="['NO', 'NAMA ORTU/WALI', 'EMAIL ORTU/WALI', 'TGL BERGABUNG', 'ACTION']">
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
                        <x-modal-default id="modal-edit-{{ $listUsers->id }}" title="Detail Data Pengguna" buttonText="Edit"
                            saveText="Update" :showSave="true" action="#" method="#">
                            <p>Edit</p>
                            <p>{{ $listUsers->name }}</p>
                        </x-modal-default>

                        {{-- Modal Delete --}}
                        <x-modal-default id="modal-delete-{{ $listUsers->id }}" title="Hapus Kategori" buttonText="Hapus"
                            saveText="Ya, Hapus" :showSave="true" action="#" method="DELETE">
                            <p class="text-bg-danger">Apakah kamu yakin ingin menghapus kategori
                                <strong>{{ $listUsers->name }}</strong>?
                            </p>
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
