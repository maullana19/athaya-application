<div x-data="tableComponent(@js($data), @js($columns))" class="p-6 bg-white border rounded-lg shadow-lg">

    <div class="flex justify-between items-center mb-3">
        {{-- Searching... --}}
        <div class="relative flex w-full max-w-sm flex-col gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                aria-hidden="true" class="absolute left-2.5 top-1/2 size-5 -translate-y-1/2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="search" x-model="search"
                class="w-full rounded border py-2 pl-10 pr-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75"
                name="search" placeholder="Search" aria-label="search" />
        </div>

        <!-- Button Action (opsional) -->
        @isset($buttonAction)
            <div>
                {{ $buttonAction }}
            </div>
        @endisset

    </div>

    <!-- Table -->
    <div class="overflow-x-auto rounded">
        <table class="table-auto border-collapse w-full ">
            <thead>
                <tr>
                    <th class="border px-2 py-2 text-center bg-gray-100">No</th>
                    <template x-for="(label, field) in columns" :key="field">
                        <th class=" border px-2 py-2 text-left bg-gray-100 text-sm" x-text="label"></th>
                    </template>
                    @if (isset($actions))
                        <th class="border px-2 py-2 bg-gray-100 text-sm">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                <template x-for="(row, index) in paginatedData" :key="row.id">
                    <tr>
                        <!-- Kolom nomor urut -->
                        <td class="border px-2 py-2 text-center">
                            <span x-text="(page - 1) * perPage + index + 1"></span>
                        </td>

                        <!-- Kolom data -->
                        <template x-for="(label, field) in columns" :key="field">
                            <td class="border px-2 py-2 text-sm">
                                <template x-if="field.includes('badge')">
                                    <span x-html="row[field]"></span>
                                </template>
                                <template x-if="!field.includes('badge')">
                                    <span x-text="row[field]"></span>
                                </template>
                            </td>
                        </template>

                        <!-- Kolom aksi -->
                        @if (isset($actions))
                            <td class="border px-2 py-2 flex gap-2">
                                {{ $actions }}
                            </td>
                        @endif
                    </tr>
                </template>
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-between items-center mt-4">
        <button class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50" @click="prevPage" :disabled="page === 1">
            Back
        </button>

        <span>Halaman <span x-text="page"></span> dari <span x-text="totalPages"></span></span>

        <button class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50" @click="nextPage"
            :disabled="page === totalPages">
            Next
        </button>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function tableComponent(data, columns) {
                return {
                    rawData: data,
                    columns: columns,
                    search: "",
                    page: 1,
                    perPage: 10,

                    get filteredData() {
                        if (!this.search) return this.rawData;
                        return this.rawData.filter(row =>
                            Object.values(row).some(val =>
                                String(val).toLowerCase().includes(this.search.toLowerCase())
                            )
                        );
                    },

                    get totalPages() {
                        return Math.ceil(this.filteredData.length / this.perPage) || 1;
                    },

                    get paginatedData() {
                        let start = (this.page - 1) * this.perPage;
                        return this.filteredData.slice(start, start + this.perPage);
                    },

                    nextPage() {
                        if (this.page < this.totalPages) this.page++;
                    },

                    prevPage() {
                        if (this.page > 1) this.page--;
                    }
                }
            }
        </script>
    @endpush
@endonce
