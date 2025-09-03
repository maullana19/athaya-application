@extends('layouts.app')

@section('title', 'Admin | Akun Bank')

@section('content')
    <x-datatable :title="'Data Akun Bank'" :columns="['NO', 'NAMA BANK', 'NAMA PEMILIK', 'NO. REKENING', 'STATUS', 'ACTION']">
        <x-slot name="perPage">

            <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                <select
                    class="dark:bg-dark-900 shadow-theme-sm focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                    @change="window.location = '?per_page=' + $event.target.value">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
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

        <x-slot name="buttonAction">
            {{-- Modal Button Add --}}
            <x-modal-default id="modal-add-bank-account" title="Buat Data Bank" buttonText="Buat Akun Bank"
                saveText="Simpan" :showSave="true" action="{{ route('admin.bank.store') }}" method="POST">

                <input type="hidden" name="status" value="inactive">
                <div class="p-4 grid sm:grid-cols-1 xl:grid-cols-2 gap-6">

                    <div>
                        <label class="mb-1.5 block  dark:text-gray-400">
                            Pilih Bank
                        </label>
                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                            <select name="bank_name"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                                @change="isOptionSelected = true">
                                <option value="" class=" dark:bg-gray-900 dark:text-gray-400">
                                    Pilih Bank
                                </option>
                                <option value="bca" class=" dark:bg-gray-900 dark:text-gray-400">
                                    BCA
                                </option>
                                <option value="bni" class=" dark:bg-gray-900 dark:text-gray-400">
                                    BNI
                                </option>
                                <option value="mandiri" class=" dark:bg-gray-900 dark:text-gray-400">
                                    Mandiri
                                </option>
                                <option value="others" class=" dark:bg-gray-900 dark:text-gray-400">
                                    Lainnya
                                </option>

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
                    </div>

                    <div>
                        <label class="mb-1.5 block  dark:text-gray-400 ">
                            No.Rekening
                        </label>
                        <div class="relative">
                            <input type="text" name="account_number"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Pemilik
                        </label>

                        <div class="relative">
                            <input type="text" name="account_name"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        </div>
                    </div>
                </div>

            </x-modal-default>
        </x-slot>

        @forelse ($dataBank as $listBank)
            <tr>
                {{-- No --}}
                <td class="py-3 text-theme-sm dark:text-gray-400">
                    {{ $loop->iteration + ($dataBank->currentPage() - 1) * $dataBank->perPage() }}
                </td>

                <td class="py-3 text-theme-sm dark:text-gray-400 uppercase">
                    {{ $listBank->bank_name }}
                </td>

                <td class="py-3 text-theme-sm dark:text-gray-400">
                    {{ $listBank->account_name }}
                </td>

                <td class="py-3 text-theme-sm dark:text-gray-400">
                    {{ $listBank->account_number }}
                </td>

                <td class="py-3">

                    <div class="flex items-center gap-2">
                        <span
                            class="h-2 w-2 rounded-full {{ $listBank->status === 'active' ? 'bg-success-500' : 'bg-error-500' }}">
                        </span>
                        <span
                            class="text-theme-sm {{ $listBank->status === 'active' ? 'text-success-500' : 'text-error-500' }}">
                            {{ $listBank->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </td>

                {{-- Aksi --}}
                <td class="py-3 flex flex-row items-center gap-2">

                    @if ($listBank->status === 'active')
                        <form action="{{ route('admin.bank.update-status', $listBank->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="inactive">
                            <x-button-primary variant="danger" type="submit" size="sm">
                                Nonaktifkan
                            </x-button-primary>
                        </form>
                    @else
                        <form action="{{ route('admin.bank.update-status', $listBank->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="active">
                            <x-button-primary variant="success" type="submit" size="sm">
                                Aktifkan
                            </x-button-primary>
                        </form>
                    @endif


                    <x-modal-default id="modal-delete-{{ $listBank->id }}" title="Hapus Akun Bank" buttonText="Hapus"
                        buttonType="icon" saveText="Ya, Hapus" :showSave="true"
                        action="{{ route('admin.bank.destroy', $listBank->id) }}" method="DELETE">
                        <x-slot:icon>
                            {{-- SVG ICON DELETE --}}
                            <svg class="text-error-500" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </x-slot:icon>

                        <div class="py-6">
                            <p class="tracking-wider">Apakah kamu yakin ingin menghapus akun bank
                                <strong class="text-error-500">{{ $listBank->bank_name }}</strong> untuk
                                <strong class="text-error-500 underline">{{ $listBank->account_name }} ?</strong>
                            </p>
                        </div>

                    </x-modal-default>
                </td>
            </tr>
        @empty
            <small class="text-center text-gray-500">Tidak ada data.</small>
        @endforelse

    </x-datatable>
@endsection
