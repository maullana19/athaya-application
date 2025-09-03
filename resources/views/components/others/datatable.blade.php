@props([
    'title' => 'Title Table',
    'headers' => [],
    'rows' => [],
    'actions' => false,
])

<div x-data="{
    search: '',
    selectedRow: null,
    showModal: false,
    get filteredRows() {
        if (!this.search) return {{ json_encode($rows) }};
        return {{ json_encode($rows) }}.filter(row =>
            Object.values(row).some(val =>
                String(val).toLowerCase().includes(this.search.toLowerCase())
            )
        );
    },
    openDetail(row) {
        this.selectedRow = row;
        this.showModal = true;
    },
    closeModal() {
        this.showModal = false;
        this.selectedRow = null;
    }
}" x-init="$watch('filteredRows', () => {});" class="space-y-4">

    <!-- Search -->
    <div class="flex justify-between items-center px-3">
        <h2 class="text-lg font-semibold">{{ $title }}</h2>
        <x-text-input type="text" x-model="search" placeholder="Cari data..." />
    </div>

    <!-- Table -->
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    @foreach ($headers as $header)
                        <th class="px-4 py-2 text-left text-sm font-semibold uppercase tracking-wider">
                            {{ $header }}
                        </th>
                    @endforeach

                    @if ($actions)
                        <th class="px-4 py-2 text-left text-sm font-semibold uppercase tracking-wider">
                            Aksi
                        </th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" x-show="filteredRows.length > 0">
                <template x-for="(row, index) in filteredRows" :key="index">
                    <tr class="hover:bg-gray-50 transition">
                        @foreach (array_keys($headers) as $key)
                            <td class="px-4 py-2 text-sm">
                                <!-- Kolom No -->
                                <template x-if="'{{ $key }}' === 'no'">
                                    <span x-text="index + 1"></span>
                                </template>

                                <!-- Kolom Status -->
                                <template x-if="'{{ $key }}' === 'status'">
                                    <span x-text="row['{{ $key }}']"
                                        :class="{
                                            'bg-green-100 text-green-700 rounded-full text-xs font-medium px-2 py-1': row[
                                                '{{ $key }}'] === 'Lunas',
                                            'bg-red-100 text-red-700 rounded-full text-xs font-medium px-2 py-1': row[
                                                '{{ $key }}'] === 'Belum Lunas',
                                            'bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium px-2 py-1': row[
                                                '{{ $key }}'] === 'Menunggu'
                                        }">
                                    </span>
                                </template>

                                <!-- Kolom Total Bayar -->
                                <template x-if="'{{ $key }}' === 'total_Pembayaran'">
                                    <span x-text="formatRupiah(row['{{ $key }}'])"></span>
                                </template>

                                <!-- Kolom Lain -->
                                <template x-if="!['no', 'status', 'total_Pembayaran'].includes('{{ $key }}')">
                                    <span x-text="row['{{ $key }}'] ?? '-'"></span>
                                </template>
                            </td>
                        @endforeach

                        @if ($actions)
                            <td class="px-4 py-2 text-sm text-blue-600 hover:underline cursor-pointer"
                                @click="openDetail(row)">
                                Detail
                            </td>
                        @endif
                    </tr>
                </template>
            </tbody>

            <!-- Kosong -->
            <tbody x-show="filteredRows.length === 0">
                <tr>
                    <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}"
                        class="text-center px-4 py-4 text-gray-500">
                        Data tidak ditemukan.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div x-show="showModal" x-transition
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.away="closeModal">
        <div class="bg-white w-full max-w-3xl p-6 rounded shadow-lg">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h3 class="text-lg font-semibold">Detail Data</h3>
                <button class="text-gray-500 hover:text-gray-800" @click="closeModal">&times;</button>
            </div>

            <template x-if="selectedRow">
                <div class="space-y-2">
                    @foreach (array_keys($headers) as $key)
                        <div>
                            <span class="font-semibold text-gray-600">{{ $headers[$key] }}:</span>
                            <span x-text="selectedRow['{{ $key }}'] ?? '-'"></span>
                        </div>
                    @endforeach
                </div>
            </template>

            <div class="mt-4 flex justify-end gap-2">
                <x-primary-button>Edit</x-primary-button>
                <x-secondary-button>Hapus</x-secondary-button>
            </div>
        </div>
    </div>
</div>

<!-- Format Rupiah Function -->
<script>
    function formatRupiah(angka) {
        if (!angka) return 'Rp 0';
        const number = parseInt(angka);
        return 'Rp ' + number.toLocaleString('id-ID');
    }
</script>
