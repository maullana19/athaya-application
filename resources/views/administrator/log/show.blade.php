@extends('layouts.app')

@section('title', 'Admin | Log Aktifitas Pengguna')

@section('content')
    <x-datatable :title="'Log Activity'" :columns="['No', 'User', 'Aksi', 'Keterangan', 'Alamat IP', 'Waktu & Tanggal']">
        <x-slot name="perPage">

            <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                <select
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                    @change="window.location = '?per_page=' + $event.target.value">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                </select>
                <span
                    class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                    <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>

        </x-slot>

        <x-slot name="buttonDeleteAll">
            <form action="{{ route('admin.log-activity.destroyAll') }}" method="POST"
                onsubmit="return confirm('Yakin hapus semua data log??')">
                @csrf
                @method('DELETE')
                <x-button-primary type="submit" variant="danger">Hapus Semua</x-button-primary>
            </form>
        </x-slot>

        @forelse ($logs as $log)
            <tr>
                {{-- No --}}
                <td class="py-3 pr-5 text-theme-xs dark:text-gray-400">
                    {{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}
                </td>

                <td class="py-3 pr-5 text-theme-xs  dark:text-gray-400">
                    {{ $log->user?->role ?? 'Guest' }}
                </td>

                <td class="py-3 pr-5 text-theme-xs text-brand-500 dark:text-gray-400">
                    {{ $log->action }}
                </td>

                <td class="py-3 pr-5 text-theme-xs dark:text-gray-400">
                    {{ $log->description }}
                </td>

                <td class="py-3 pr-5 text-theme-xs dark:text-gray-400">
                    {{ $log->ip_address }}
                </td>

                <td class="py-3 pr-5 text-theme-xs dark:text-gray-400">
                    {{ $log->created_at }}
                </td>

            </tr>
        @empty
            <tr>
                <td>Tidak ada data Log.</td>
            </tr>
        @endforelse


        <x-slot name="footer">
            {{ $logs->links() }}
        </x-slot>

    </x-datatable>
@endsection
