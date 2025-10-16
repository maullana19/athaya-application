@extends('layouts.admin')

@section('title', 'Admin - Tagihan Siswa')

@section('content')

    <x-admin.ui.table :data="$dataBills" :columns="[
        'short_bill_id' => 'ID Tagihan',
        'student_name' => 'Nama Siswa',
        'amount_formatted' => 'Nominal',
        'paid_formatted' => 'Terbayar',
        'remaining_formatted' => 'Sisa',
        'start_date_formatted' => 'Tgl Awal',
        'end_date_formatted' => 'Tgl Akhir',
        'status_badge' => 'Status',
    ]">

        {{-- Button Action Add, Delete All, Export Excel --}}
        <x-slot:buttonAction>

            <div class="flex items-center gap-2">
                <x-admin.ui.buttons @click="$dispatch('open-create-bill')">
                    Buat tagihan
                </x-admin.ui.buttons>

                <a href="{{ route('admin.bill.exportExcel') }}" class="bg-green-600 text-white rounded px-3 py-1.5">
                    Export Excel
                </a>

                <form action="{{ route('admin.bill.destroyAll') }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus semua tagihan ini?')">
                    @csrf

                    @method('DELETE')

                    <x-admin.ui.buttons variant="danger" type="submit">Hapus Semua</x-admin.ui.buttons>
                </form>
            </div>

        </x-slot:buttonAction>

        {{-- Button Action Update, Delete By ID --}}
        <x-slot:actions>
            {{-- EDIT --}}
            <x-admin.ui.buttons variant="primary" size="sm"
                @click="$dispatch('open-edit-bill', {
                    id: row.id,
                    amount: row.amount,
                    paid_amount: row.paid_amount,
                    remaining_amount: row.remaining_amount,
                    status : row.status,
                    student_name: row.student_name,
                })">
                Edit
            </x-admin.ui.buttons>

            {{-- DELETE SELECT --}}
            <x-admin.ui.buttons size="sm" variant="danger"
                @click="$dispatch('open-delete-bill', {
                    id: row.id,
                    amount: row.amount,
                    student_name: row.student_name
                })">
                Hapus
            </x-admin.ui.buttons>
        </x-slot:actions>

    </x-admin.ui.table>

    {{-- CREATE --}}
    <x-admin.ui.modals name="create-bill">

        <div class="mb-4 border-b">
            <h2 class="text-lg font-semibold">Buat Tagihan</h2>
        </div>

        <form method="POST" action="{{ route('admin.bill.store') }}">
            @csrf
            <input type="hidden" name="status" value="unpaid">

            <!-- Pilih Siswa -->
            <div class="mb-4">
                <label for="students" class="block mb-2 text-sm font-medium">Pilih Siswa</label>
                <select id="students" name="students[]" multiple class="w-full">
                    @foreach ($dataStudents as $student)
                        <option value="{{ $student->id }}">{{ $student->name_student }}</option>
                    @endforeach
                </select>

                <div class="flex items-center justify-end gap-2 mt-2">
                    <button type="button" id="select-all-students"
                        class="px-3 py-1 bg-blue-600 text-sm text-white rounded">
                        Pilih Semua Siswa
                    </button>
                    <button type="button" id="clear-all-students"
                        class="flex items-center gap-2 text-sm px-3 py-1 bg-gray-100 border rounded">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2">
                                    <path stroke-dasharray="24" stroke-dashoffset="24"
                                        d="M12 20h5c0.5 0 1 -0.5 1 -1v-14M12 20h-5c-0.5 0 -1 -0.5 -1 -1v-14">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s"
                                            values="24;0" />
                                    </path>
                                    <path stroke-dasharray="20" stroke-dashoffset="20" d="M4 5h16">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.4s"
                                            dur="0.2s" values="20;0" />
                                    </path>
                                    <path stroke-dasharray="8" stroke-dashoffset="8" d="M10 4h4M10 9v7M14 9v7">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s"
                                            dur="0.2s" values="8;0" />
                                    </path>
                                </g>
                            </svg>
                        </span>
                        Hapus Semua Siswa
                    </button>
                </div>
            </div>

            <!-- Pilih Layanan -->
            <div class="mb-6">
                <label for="services" class="block mb-2 text-sm font-medium text-gray-700">Layanan Pembayaran</label>
                <select name="service_id[]" id="services" multiple>
                    @foreach ($services as $itemService)
                        <option value="{{ $itemService->id }}" data-price="{{ $itemService->price }}">
                            {{ $itemService->name_service }} - Rp{{ number_format($itemService->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center justify-end gap-2 mt-2">
                    <button type="button" id="select-all-services"
                        class="flex items-center text-sm gap-2 px-3 py-1 bg-blue-600 text-white rounded">
                        Pilih Semua Pembayaran
                    </button>
                    <button type="button" id="clear-all-services"
                        class="flex items-center gap-2 px-3 py-1 bg-gray-200  text-sm border rounded">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2">
                                    <path stroke-dasharray="24" stroke-dashoffset="24"
                                        d="M12 20h5c0.5 0 1 -0.5 1 -1v-14M12 20h-5c-0.5 0 -1 -0.5 -1 -1v-14">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s"
                                            values="24;0" />
                                    </path>
                                    <path stroke-dasharray="20" stroke-dashoffset="20" d="M4 5h16">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.4s"
                                            dur="0.2s" values="20;0" />
                                    </path>
                                    <path stroke-dasharray="8" stroke-dashoffset="8" d="M10 4h4M10 9v7M14 9v7">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s"
                                            dur="0.2s" values="8;0" />
                                    </path>
                                </g>
                            </svg>
                        </span>
                        Hapus Semua
                    </button>
                </div>
            </div>

            <!-- Amount -->
            <input type="hidden" name="amount" id="amount-hidden">
            <div class="mt-3 py-1 px-2 rounded mb-6">
                Total Nominal: <span id="total-price" class="text-green-600 font-semibold">Rp 0</span>
            </div>

            <!-- Tanggal -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <x-admin.ui.inputs label="Tgl Awal" name="start_date" type="date" />
                <x-admin.ui.inputs label="Tgl Akhir" name="end_date" type="date" />
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-4 border-t pt-2">
                <x-admin.ui.buttons type="button" variant="danger" @click="$dispatch('close-create-bill')">
                    Batal
                </x-admin.ui.buttons>
                <x-admin.ui.buttons type="submit" variant="success">Simpan</x-admin.ui.buttons>
            </div>
        </form>

    </x-admin.ui.modals>

    {{-- EDIT --}}
    <div x-data="{
        modalIsOpen: false,
        billId: null,
        billAmount: 0,
        billPaidAmount: 0,
        billRemainingAmount: 0,
        billStatus: '',
        billStudentName: '',
        calcRemaining() {
            this.billRemainingAmount = this.billAmount - this.billPaidAmount;
        }
    }"
        @open-edit-bill.window="
        modalIsOpen = true;
        billId = $event.detail.id;
        billAmount = $event.detail.amount;
        billPaidAmount = $event.detail.paid_amount;
        billRemainingAmount = $event.detail.remaining_amount;
        billStudentName = $event.detail.student_name;
        billStatus = $event.detail.status;
    "
        @close-edit-bill.window="modalIsOpen = false">

        <div x-show="modalIsOpen" x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto"
                x-transition.scale>

                <div class="mb-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Data Tagihan</h2>
                </div>

                <form :action="`{{ route('admin.bill.update', ':id') }}`.replace(':id', billId)" method="POST"
                    class="w-full">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium ">Nama siswa</label>
                            <p x-text="billStudentName"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium ">Status saat ini</label>
                            <p x-text="billStatus"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <!-- Total -->
                        <div>
                            <label class="block text-sm font-medium ">Total Tagihan</label>
                            <input type="number" x-model="billAmount" name="amount" @input="calcRemaining()"
                                class="w-full border rounded px-2 py-1">
                        </div>

                        <!-- Terbayar -->
                        <div>
                            <label class="block text-sm font-medium ">Terbayar</label>
                            <input type="number" x-model="billPaidAmount" name="paid_amount" @input="calcRemaining()"
                                class="w-full border rounded px-2 py-1">
                        </div>

                        <!-- Sisa -->
                        <div>
                            <label class="block text-sm font-medium ">Sisa</label>
                            <input type="number" x-model="billRemainingAmount" name="remaining_amount" readonly
                                class="w-full border rounded px-2 py-1 bg-gray-100">
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium ">Status</label>
                            <select name="status" x-model="billStatus" class="w-full border rounded px-2 py-1">
                                <option value="unpaid">Belum Bayar</option>
                                <option value="installment">Cicilan</option>
                                <option value="paid">Lunas</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-2">
                        <x-admin.ui.buttons type="button" variant="outline" @click="$dispatch('close-edit-bill')">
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
        billId: null,
        billAmount: '',
        billStudentName: '',
    }"
        @open-delete-bill.window="
        modalIsOpen = true;
        billId = $event.detail.id;
        billAmount = $event.detail.amount;
        billStudentName = $event.detail.name_student;
    "
        @close-delete-bill.window="modalIsOpen = false" x-cloak>
        <div x-show="modalIsOpen"
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 backdrop-blur-md p-4"
            x-transition.opacity>
            <div x-show="modalIsOpen" class="bg-white rounded shadow-xl p-6 w-full max-w-md" x-transition.scale>

                <div class="mb-4">
                    <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
                </div>

                <h1 class="text-red-500">
                    Apakah anda yakin ingin mengapus data tagihan :
                </h1>

                <ul class="list-disc p-6">
                    <li>
                        ID : <strong x-text="billId"></strong>
                    </li>
                    <li>
                        Nominal : Rp<strong x-text="billAmount"></strong>
                    </li>
                    <li>
                        Siswa : <strong x-text="billStudentName"></strong>
                    </li>
                </ul>

                <p>Silahkan back up data terlebih dahulu jika diperlukan.</p>


                <div class="flex justify-end gap-4 border-t pt-2">
                    <button @click="modalIsOpen = false" class="px-4 py-2 rounded border hover:bg-gray-100 transition">
                        Batal
                    </button>

                    <form :action="`{{ route('admin.bill.destroy', ':id') }}`.replace(':id', billId)" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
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
        <script>
            function multiServiceCombo({
                options = []
            }) {
                return {
                    options: options.map(o => ({
                        value: o.value?.toString() ?? '',
                        label: o.label ?? '',
                        price: Number(o.price ?? 0)
                    })),
                    selected: [],
                    isOpen: false,
                    get labelText() {
                        if (this.selected.length === 0) return 'Please select';
                        const labels = this.options.filter(o => this.selected.includes(o.value)).map(o => o.label);
                        return labels.join(', ');
                    },

                    init() {},

                    toggle(checkbox) {
                        const val = checkbox.value.toString();
                        if (checkbox.checked) {

                            if (!this.selected.includes(val)) this.selected.push(val);
                        } else {
                            this.selected = this.selected.filter(v => v !== val);
                        }
                        this.syncHidden();
                        this.updateAmountDisplay();
                    },

                    syncHidden() {
                        const container = this.$refs.hiddenContainer;
                        if (!container) return;
                        container.innerHTML = '';
                        this.selected.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'service_id[]';
                            input.value = id;
                            container.appendChild(input);
                        });
                    },

                    updateAmountDisplay() {
                        const total = this.options
                            .filter(o => this.selected.includes(o.value))
                            .reduce((s, o) => s + Number(o.price || 0), 0);

                        const hidden = document.getElementById('amount-hidden') || this.$refs.amountHidden;
                        if (hidden) hidden.value = total;

                        const disp = this.$root.querySelector('[x-ref="amountDisplay"]') || this.$refs.amountDisplay;
                        if (disp) disp.value = 'Rp ' + this.formatCurrency(total);
                    },

                    formatCurrency(v) {
                        return new Intl.NumberFormat('id-ID', {
                            minimumFractionDigits: 0
                        }).format(v);
                    }
                }
            };
        </script>

        <script type="module">
            const studentSelect = new TomSelect("#students", {
                plugins: ['remove_button'],
                maxItems: null,
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            document.getElementById('select-all-students').addEventListener('click', function() {
                let select = document.getElementById('students');
                for (let option of select.options) {
                    option.selected = true;
                }

                select.tomselect.setValue([...Array.from(select.options)].map(opt => opt.value));
            });

            document.getElementById('clear-all-students').addEventListener('click', () => {
                studentSelect.clear();
            });

            // === Services ===
            const serviceSelect = new TomSelect('#services', {
                plugins: ['remove_button'],
                maxItems: null,
                onChange: calcTotal
            });

            function calcTotal(values) {
                let total = 0;
                const selectEl = document.getElementById('services');

                (values || [])
                .forEach(val => {
                    let opt = selectEl.querySelector(`option[value="${val}"]`);
                    let price = parseInt(opt?.dataset.price || 0);
                    total += price;
                });

                document.querySelector('#amount-hidden').value = total;
                document.querySelector('#total-price').textContent =
                    "Rp " + new Intl.NumberFormat('id-ID').format(total);
            }

            document.getElementById('select-all-services').addEventListener('click', () => {
                const allValues = Array.from(document.querySelectorAll('#services option')).map(o => o.value);
                serviceSelect.addItems(allValues);
            });

            document.getElementById('clear-all-services').addEventListener('click', () => {
                serviceSelect.clear();
            });
        </script>
    @endpush
@endonce
