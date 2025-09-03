@props([
    'nominal' => 0,
    'title' => 'Pembayaran SPP Saat ini',
    'modalId' => 'update-nominal-spp',
])

<div class="mb-8 space-y-4">
    <h1 class="text-xl font-bold">{{ $title }}:</h1>
    <div class="flex justify-between items-center p-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <div>
            <h5 class="mb-2 text-2xl font-bold text-green-600 tracking-tight">
                Rp{{ number_format($nominal, 0, ',', '.') }}</h5>
            <p>Untuk mengubah nominal pembayaran berdasarkan ketentuan silahkan tekan tombol update.</p>
        </div>

        <x-secondary-button data-modal-target="{{ $modalId }}" data-modal-toggle="{{ $modalId }}">
            Update
        </x-secondary-button>

        <div id="{{ $modalId }}" tabindex="-1" aria-hidden="true"
            class="hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full h-[calc(100%-1rem)] overflow-y-auto overflow-x-hidden max-h-full">
            <div class="relative p-4 w-full max-w-md">
                <div class="relative bg-white rounded-lg shadow-sm">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                        <h3 class="text-lg font-semibold">Masukan jumlah nominal</h3>
                        <button type="button"
                            class="bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center"
                            data-modal-toggle="{{ $modalId }}">
                            <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                        </button>
                    </div>

                    <form class="p-4 md:p-5">
                        <div class="grid gap-4 mb-6 grid-cols-2">
                            <div class="col-span-2">
                                <label for="price" class="block mb-2 text-sm font-medium">Nominal</label>
                                <input type="number" name="price" id="price"
                                    class="bg-gray-50 border border-gray-300 text-sm rounded-lg block w-full p-2.5"
                                    placeholder="500000" required>
                            </div>

                            <div class="col-span-2">
                                <label for="description" class="block mb-2 text-sm font-medium">Keterangan</label>
                                <textarea id="description" rows="4"
                                    class="block p-2.5 w-full text-sm bg-gray-50 rounded-lg border border-gray-300"
                                    placeholder="Tuliskan keterangan untuk log"></textarea>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button type="submit">
                                Update
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
