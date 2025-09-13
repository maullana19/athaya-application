@props([
    'titlePost' => 'Titles',
    'datePost' => '1-1-2025',
    'contentPost' => 'Isi content',
    'urlPost' => '#',
    'imgPostUrl' => '',
])

<a href="{{ $urlPost }}"
    class="min-w-[240px] p-4 bg-white border-emerald-200 shadow rounded-xl border flex flex-col">

    {{-- gambar --}}
    <div class="w-full h-[160px] overflow-hidden rounded-md">
        <img src="{{ $imgPostUrl ? asset('storage/' . $imgPostUrl) : asset('images/no-images.jpg') }}"
            onerror="this.onerror=null;this.src='{{ asset('images/no-images.jpg') }}';" alt="Photos"
            class="w-full h-full object-cover" />
    </div>

    {{-- title --}}
    <div class="flex flex-col mt-3 px-2">
        <h1 class="font-semibold text-gray-900 line-clamp-1">
            {{ $titlePost }}
        </h1>
        <small class="text-gray-500">
            Tgl: {{ \Carbon\Carbon::parse($datePost)->format('d-m-Y') }}
        </small>
    </div>

    {{-- content --}}
    <p class="mt-2 text-gray-600 text-sm px-2 line-clamp-1">
        {{ $contentPost }}
    </p>
</a>
