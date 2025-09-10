@props([
    'titlePost' => 'Titles',
    'datePost' => '1-1-2025',
    'contentPost' => 'Isi content',
    'urlPost' => '#',
])
<a href="{{ $urlPost }}" class="min-w-[250px] p-4 bg-white shadow rounded-xl border">
    <div class="flex flex-col">
        <h1 class="font-semibold text-gray-900 line-clamp-2">
            {{ $titlePost }}
        </h1>
        <small class=" text-gray-500">
            {{ \Carbon\Carbon::parse($datePost)->format('d-m-Y') }}
        </small>
    </div>
    <p class="mt-2 text-gray-600 text-sm line-clamp-1">
        {{ $contentPost }}
    </p>
</a>
