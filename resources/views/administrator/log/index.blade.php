@extends('layouts.admin')

@section('title', 'Admin | Log Aktifitas Sistem')

@section('content')

    <x-admin.ui.table :data="$dataLogs" :columns="[
        'action' => 'Aktifitas',
        'description' => 'Keterangan',
        'ip_address' => 'IP',
        'username' => 'USER',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>
            <form action="{{ route('admin.log.destroyAll') }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus semua data log sistem ini?')">
                @csrf

                @method('DELETE')

                <x-admin.ui.buttons variant="danger" type="submit">Hapus Semua</x-admin.ui.buttons>
            </form>
        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>


        </x-slot:actions>

    </x-admin.ui.table>
@endsection
