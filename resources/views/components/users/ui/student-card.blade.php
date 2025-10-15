@props([
    'nameStudent',
    'codeStudent',
    'nisnStudent',
    'photoStudent' => null,
    'detailUrl' => '#',
    'createdDate',
    'statusStudent',
])

<div class="relative w-full max-w-lg mx-auto rounded-xl shadow-md border overflow-hidden bg-emerald-600">
    {{-- Background Bergelombang --}}
    <div class="absolute inset-0 z-0">
        <svg viewBox="0 0 500 150" preserveAspectRatio="none" class="w-full h-full">
            <path d="M0,0 C150,100 350,0 500,100 L500,150 L0,150 Z" fill="#41A67E" opacity="0.6" />
        </svg>
    </div>

    <small class="absolute right-3 top-2 z-10 text-gray-100">
        Paud Athaya
    </small>

    {{-- Konten Utama --}}
    <div class="relative z-10 flex items-center gap-4 p-5 mt-4 ">
        {{-- Foto --}}
        <div
            class="flex-shrink-0 w-16 h-16 rounded-full ring-1 ring-gray-400 overflow-hidden bg-gray-100 shadow-lg flex items-center justify-center">
            @if (!empty($photoStudent))
                <img src="{{ $photoStudent }}"
                    onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';"
                    alt="Foto {{ $nameStudent }}" class="w-full h-full object-cover">
            @else
                <svg xmlns="http://www.w3.org/2000/svg" class="size-8 text-gray-400" viewBox="0 0 256 256">
                    <path fill="currentColor"
                        d="m226.53 56.41l-96-32a8 8 0 0 0-5.06 0l-96 32A8 8 0 0 0 24 64v80a8 8 0 0 0 16 0V75.1l33.59 11.19a64 64 0 0 0 20.65 88.05c-18 7.06-33.56 19.83-44.94 37.29a8 8 0 1 0 13.4 8.74C77.77 197.25 101.57 184 128 184s50.23 13.25 65.3 36.37a8 8 0 0 0 13.4-8.74c-11.38-17.46-27-30.23-44.94-37.29a64 64 0 0 0 20.65-88l44.12-14.7a8 8 0 0 0 0-15.18ZM176 120a48 48 0 1 1-86.65-28.45l36.12 12a8 8 0 0 0 5.06 0l36.12-12A47.9 47.9 0 0 1 176 120m-48-32.43L57.3 64L128 40.43L198.7 64Z" />
                </svg>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex-1">
            <h3 class="font-semibold text-white text-shadow-lg">{{ $nameStudent }}</h3>
            <p class="text-sm bg-gray-100 rounded text-emerald-700 inline-flex px-1">{{ $codeStudent }}</p>
            <p class="text-xs text-white">NISN: {{ $nisnStudent }}</p>
        </div>

        {{-- Aksi --}}
        <div>
            <a href="{{ $detailUrl }}"
                class="flex bg-white text-gray-600 rounded-full p-2 shadow border border-emerald-600 hover:bg-emerald-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1L377.9 88L407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9l46.1 46.1l-134.3 134.2c-2.9 2.9-6.5 5-10.4 6.1L186.9 325l16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25c-28.1-28.1-73.7-28.1-101.8 0M88 64c-48.6 0-88 39.4-88 88v272c0 48.6 39.4 88 88 88h272c48.6 0 88-39.4 88-88V312c0-13.3-10.7-24-24-24s-24 10.7-24 24v112c0 22.1-17.9 40-40 40H88c-22.1 0-40-17.9-40-40V152c0-22.1 17.9-40 40-40h112c13.3 0 24-10.7 24-24s-10.7-24-24-24z" />
                </svg>
            </a>
        </div>
    </div>

    {{-- Footer --}}
    <div class="relative z-10 bg-emerald-600 px-4 py-2 text-xs text-gray-100 flex justify-between items-center">
        <span class="bg-gray-100 text-emerald-700 rounded px-2">{{ $statusStudent }}</span>
        <span class="italic">{{ $createdDate->format('d/m/Y') }}</span>
    </div>
</div>
