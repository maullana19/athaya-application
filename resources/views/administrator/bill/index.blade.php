@extends('layouts.app')

@section('title', 'Admin | Tagihan siswa')

@section('content')
    <x-datatable :title="'Data Tagihan'" :columns="[
        'NO',
        'NAMA SISWA',
        'NAMA TAGIHAN',
        'JML. TAGIHAN',
        'JML. TERBAYAR',
        'SISA TAGIHAN',
        'DARI TGL',
        'SAMPAI TGL',
        'TGL DIUPDATE',
        'STATUS',
        'ACTION',
    ]">
        <x-slot name="perPage">

            <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                <select
                    class="dark:bg-dark-900 shadow-theme-sm focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                    @change="window.location = '?per_page=' + $event.target.value">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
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

        {{-- Modal Add Bill --}}
        <x-slot name="buttonAction">
            <x-modal-default id="modal-add-bill" title="Buat tagihan" buttonText="+ Tagihan" saveText="Simpan"
                :showSave="true" action="{{ route('admin.bill.store') }}" method="POST">

                <input type="hidden" name="status" value="unpaid">

                <div class="p-4 grid grid-cols-1 h-[372px] overflow-y-auto gap-6 text-theme-xl">

                    {{-- Pemilihan siswa tagihan --}}
                    <div x-data="{ allStudents: false }">
                        <div>
                            <label class="flex  items-center gap-2">
                                <input type="checkbox" name="all_students" value="1" x-model="allStudents"
                                    class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 p-6">
                                <span class="text-gray-900 dark:text-gray-400">Terapkan ke semua siswa</span>
                            </label>
                        </div>

                        <!-- Student selector - disabled when all_students checked -->
                        <div x-show="!allStudents">
                            <div x-data="{
                                open: false,
                                search: '',
                                selected: null,
                                options: @js($dataStudent)
                            }">
                                <label class="mb-1.5 block text-gray-900 dark:text-gray-400">Pilih siswa</label>
                                <div class="relative">
                                    <!-- Input pencarian -->
                                    <input type="text" x-model="search" @focus="open = true"
                                        placeholder="Cari siswa/Nisn ..."
                                        class="w-full border rounded-lg px-4 py-2.5 text-gray-900 dark:bg-gray-900 dark:text-white" />

                                    <!-- Dropdown -->
                                    <ul x-show="open"
                                        class="absolute z-50 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border shadow-theme-lg bg-white dark:bg-gray-900 dark:text-white">
                                        <template @click.outside="open = false"
                                            x-for="student in options.filter(o => o.name_student.toLowerCase().includes(search.toLowerCase()) || (o.code_student && o.code_student.toLowerCase().includes(search.toLowerCase())))"
                                            :key="student.id">
                                            <li @click="selected = student; search = student.name_student; open = false"
                                                class="cursor-pointer px-4 py-2 text-gray-900 hover:bg-gray-200 dark:hover:bg-gray-800">
                                                <span x-text="student.name_student"></span> |
                                                <span x-text="student.code_student"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <!-- hidden input untuk kirim ke backend -->
                                <input type="hidden" name="student_id" x-bind:value="selected ? selected.id : ''">
                            </div>

                        </div>
                    </div>


                    <div>
                        <label class="mb-1.5 block text-gray-900  dark:text-gray-400">
                            Pilih Pembayaran
                        </label>
                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent text-theme-xl">
                            <select name="service_id"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                                @change="isOptionSelected = true">
                                <option value="" class=" dark:bg-gray-900 dark:text-gray-400">
                                    Pilih Pembayaran
                                </option>
                                @foreach ($dataService as $listService)
                                    <option value="{{ $listService->id }}" class=" dark:bg-gray-900 dark:text-gray-400">
                                        {{ $listService->name_service }}
                                    </option>
                                @endforeach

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
                        <label class="mb-1.5 block text-gray-900  dark:text-gray-400 ">
                            Masukan Nominal Tagihan
                        </label>
                        <div class="relative">
                            <span
                                class="absolute top-1/2 left-0 -translate-y-1/2 border-r border-gray-200 px-3.5 py-3 text-gray-500 dark:border-gray-800 dark:text-gray-400">

                                Rp

                            </span>
                            <input type="number" placeholder="cth 500000" name="amount"
                                class="dark:bg-dark-900  focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pl-[62px] text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-gray-900 dark:text-gray-400">
                            Tanggal Jatuh Tempo
                        </label>

                        <div class="relative">
                            <input type="text" name="date_range" id="date_range"
                                class="datepicker h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-gray-800"
                                placeholder="Pilih tanggal" />

                            <span class=" absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z"
                                        fill="" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="text-error-500">* Periksa dan cek kembali semua data, mulai dari wali siswa, siswa,
                            hingga
                            nominal
                            tagihan, apakah data
                            yang di inputkan sudah benar?</p>
                    </div>
                </div>

            </x-modal-default>
        </x-slot>

        <x-slot name="buttonDeleteAll">
            <form action="{{ route('admin.bill.destroyAll') }}" method="POST"
                onsubmit="return confirm('Yakin hapus semua tagihan?')">
                @csrf
                @method('DELETE')
                <x-button-primary type="submit" variant="danger">Hapus Semua</x-button-primary>
            </form>
        </x-slot>

        <x-slot name="buttonExport">
            <a href="{{ route('admin.bill.export') }}">
                <x-button-primary variant="outlined">Export Excel</x-button-primary>
            </a>
        </x-slot>

        @forelse ($dataBills as $listBill)
            <tr>
                {{-- No --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $loop->iteration + ($dataBills->currentPage() - 1) * $dataBills->perPage() }}
                </td>

                {{-- Nama Siswa --}}
                <td class="py-3 pr-5 text-theme-sm  dark:text-gray-400">
                    {{ $listBill->student->name_student ?? 'Data telah dihapus !' }}
                </td>

                {{-- Nama Layanan --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listBill->service->name_service ?? 'Data telah dihapus !' }}
                </td>

                {{-- Tagihan --}}
                <td class="py-3 pr-5 text-theme-sm font-semibold text-brand-500 dark:text-gray-400">
                    {{ $listBill->amount ? 'Rp ' . number_format($listBill->amount, 0, ',', '.') : 'Data telah dihapus !' }}
                </td>

                {{-- Dibayar --}}
                <td class="py-3 pr-5 text-theme-sm font-semibold text-success-500 dark:text-gray-400">
                    {{ $listBill->paid_amount ? 'Rp ' . number_format($listBill->paid_amount, 0, ',', '.') : 'Data telah dihapus !' }}
                </td>

                {{-- Sisa --}}
                <td class="py-3 pr-5 text-theme-sm font-semibold text-error-500 dark:text-gray-400">
                    {{ $listBill->remaining_amount ? 'Rp ' . number_format($listBill->remaining_amount, 0, ',', '.') : 'Data telah dihapus !' }}
                </td>

                {{-- Tanggal Mulai --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listBill->start_date ? \Carbon\Carbon::parse($listBill->start_date)->format('d/m/Y') : '' }}
                </td>

                {{-- Tanggal Akhir --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listBill->end_date ? \Carbon\Carbon::parse($listBill->end_date)->format('d/m/Y') : '' }}
                </td>

                {{-- Diupdate Tanggal --}}
                <td class="py-3 pr-5 text-theme-sm dark:text-gray-400">
                    {{ $listBill->end_date ? \Carbon\Carbon::parse($listBill->updated_at)->format('d/m/Y') : '' }}
                </td>

                {{-- Status --}}
                <td class="py-3 pr-5">
                    <span
                        class="text-theme-sm inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-white
                            {{ $listBill->computed_status === 'unpaid' ? 'bg-error-500' : '' }}
                            {{ $listBill->computed_status === 'installment' ? 'bg-warning-500' : '' }}
                            {{ $listBill->computed_status === 'paid' ? 'bg-success-500' : '' }}
                            {{ $listBill->computed_status === 'expired' ? 'bg-gray-500' : '' }}">

                        {{ $listBill->computed_status === 'unpaid' ? 'Belum lunas' : '' }}
                        {{ $listBill->computed_status === 'installment' ? 'Menyicil' : '' }}
                        {{ $listBill->computed_status === 'paid' ? 'Lunas' : '' }}
                        {{ $listBill->computed_status === 'expired' ? 'Expired' : '' }}
                    </span>
                </td>

                {{-- Aksi --}}
                <td class="py-3 pr-5 flex items-center gap-2">
                    {{-- Modal Edit --}}
                    <x-modal-default id="modal-edit-{{ $listBill->id }}" title="Ubah Status Tagihan" buttonText="Edit"
                        saveText="Simpan" :showSave="true" buttonType="icon"
                        action="{{ route('admin.bill.updateStatus', $listBill->id) }}" method="PUT">

                        <x-slot:icon>
                            {{-- SVG ICON EDIT --}}
                            <svg class="text-brand-500" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.862 4.487l1.65 1.65a1.125 1.125 0 010 1.591l-9.19 9.19-3.712.413a.563.563 0 01-.62-.62l.413-3.712 9.19-9.19a1.125 1.125 0 011.591 0zM19.5 7.125L16.875 4.5" />
                            </svg>
                        </x-slot:icon>

                        <div x-data="{ status: 'unpaid' }"
                            class="space-y-4 p-6 border text-theme-xl shadow-theme-lg rounded-lg mt-6">

                            {{-- Pilih Status --}}
                            <div class="space-y-4 mb-6">
                                <label for="status" class="block font-medium text-gray-800 dark:text-gray-300">
                                    Pilih Status
                                </label>
                                <select name="status" id="status" x-model="status"
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-900 dark:text-white space-y-4">
                                    <option value="unpaid" class="text-error-500 font-bold">Belum Lunas</option>
                                    <option value="installment" class="text-warning-500 font-bold">Menyicil</option>
                                    <option value="paid" class="text-success-500 font-bold">Lunas</option>
                                </select>
                            </div>

                            {{-- Field Cicilan --}}
                            <div x-show="status === 'installment'" x-transition class="text-theme-xl">
                                <label for="paid_amount" class="block font-medium text-gray-800 dark:text-gray-300 mb-3">
                                    Jumlah Dibayar
                                </label>
                                <input type="number" step="0.01" name="paid_amount" id="paid_amount"
                                    placeholder="Silahkan masukan jumlah cicilan yang akan dibayar ..."
                                    class="w-full rounded-lg border-warning-500 border dark:bg-gray-900 dark:text-white p-4">
                            </div>

                        </div>

                    </x-modal-default>

                    {{-- Modal Delete --}}
                    <x-modal-default id="modal-delete-{{ $listBill->id }}" title="Hapus Tagihan" buttonText="Hapus"
                        saveText="Ya, Hapus" :showSave="true" buttonType="icon"
                        action="{{ route('admin.bill.destroy', $listBill->id) }}" method="DELETE">

                        <x-slot:icon>
                            {{-- SVG ICON DELETE --}}
                            <svg class="text-error-500" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </x-slot:icon>

                        <div class="py-6 text-theme-xl">
                            <p>Apakah anda yakin ingin menghapus Tagihan :
                                <strong class="text-error-500">{{ $listBill->service->name_service }}</strong> untuk siswa
                                <strong class="text-error-500 underline">{{ $listBill->student->name_student }}?</strong>
                            </p>
                        </div>

                    </x-modal-default>
                </td>
            </tr>
        @empty
            <small class="text-center text-gray-500">Tidak ada data tagihan.</small>
        @endforelse


        <x-slot name="footer">
            {{ $dataBills->links() }}
        </x-slot>

    </x-datatable>

@endsection
