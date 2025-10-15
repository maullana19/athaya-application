<div x-data="dataTable({{ json_encode($dataQuery) }}, {{ json_encode($columns) }})" class="overflow-x-auto rounded-xl border border-gray-200 bg-white p-6">

    <!-- Header section -->
    <div class="flex justify-between items-center mb-4">
        <div>
            {{ $titleTable }}
        </div>
        <div class="flex items-center gap-3">

            <input type="text" x-model="search" placeholder="cari..."
                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                       dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300
                       bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400
                       focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900
                       dark:text-white/90 dark:placeholder:text-white/30" />

            <x-button-primary variant="primary">Create</x-button-primary>
            <x-button-primary variant="outlined">Export</x-button-primary>
            <x-button-primary variant="danger">Delete All</x-button-primary>
        </div>
    </div>

    <!-- Table -->
    <table class="table-auto w-full text-left border-collapse">
        <thead class="bg-gray-100 font-semibold">
            <tr class="bg-gray-100 text-left font-semibold">
                <template x-for="(label, col) in columns" :key="col">
                    <th class="px-4 py-2 cursor-pointer" @click="sort(col)" x-text="label"></th>
                </template>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <template x-for="row in paginatedData" :key="row.id">
                <tr class="border-t">
                    <template x-for="col in Object.keys(columns)" :key="col">
                        <td class="px-4 py-1" x-text="row[col]"></td>
                    </template>

                    <td class="px-4 py-2 flex gap-2">
                        <x-button-primary href="{{ $routeEdit }}" variant="outlined">Edit</x-button-primary>

                        <form action="{{ $routeDelete }}" method="POST"
                            onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <x-button-primary type="submit" variant="danger">Delete</x-button-primary>
                        </form>
                    </td>
                </tr>
            </template>
        </tbody>

    </table>

    <!-- Pagination -->
    <div class="flex justify-end items-center gap-6 mt-6">
        <x-button-primary @click="prevPage" variant="outlined">Prev</x-button-primary>
        <span x-text="currentPage" class="border bg-brand-50 rounded-lg px-2 py-1"></span>
        <x-button-primary @click="nextPage" variant="outlined">Next</x-button-primary>
    </div>
</div>

<script>
    function dataTable(initialData, columns) {
        return {
            data: initialData,
            columns: columns,
            search: '',
            perPage: 10,
            currentPage: 1,
            sortedField: columns[0],
            sortOrder: 'asc',

            get filteredData() {
                if (!this.search) return this.data;
                return this.data.filter(row =>
                    Object.values(row).some(val =>
                        String(val).toLowerCase().includes(this.search.toLowerCase())
                    )
                );
            },

            get paginatedData() {
                let start = (this.currentPage - 1) * this.perPage;
                return this.filteredData.slice(start, start + this.perPage);
            },

            sort(field) {
                this.sortOrder = (this.sortedField === field && this.sortOrder === 'asc') ? 'desc' : 'asc';
                this.sortedField = field;
                this.data.sort((a, b) => {
                    if (this.sortOrder === 'asc') return a[field] > b[field] ? 1 : -1;
                    return a[field] < b[field] ? 1 : -1;
                });
            },

            nextPage() {
                if (this.currentPage * this.perPage < this.filteredData.length) this.currentPage++;
            },

            prevPage() {
                if (this.currentPage > 1) this.currentPage--;
            }
        }
    }
</script>
