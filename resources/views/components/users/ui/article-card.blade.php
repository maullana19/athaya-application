@props([
    'titleArticle' => '',
    'subArticle' => '',
    'imgArticle' => null,
    'urlArticle' => '',
    'dateArticle' => '01-05-2025',
])

<article class="flex items-center gap-3 bg-white max-w-lg mx-auto rounded-lg shadow-lg p-4 min-w-72 max-h-56">
    {{-- Thumbnail --}}
    <div class="flex-shrink-0 w-20 h-24 overflow-hidden rounded-md border">
        <img src="{{ !empty($imgArticle) ? $imgArticle : asset('images/no-images.jpg') }}"
            onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';" alt="images"
            class="object-cover w-full h-full">
    </div>

    {{-- Content --}}
    <div class="flex flex-col justify-between text-sm overflow-hidden">
        <a href="{{ $urlArticle }}" class="font-semibold text-sm text-gray-800 line-clamp-2">
            {{ $titleArticle }}</span>
        </a>
        <small class="text-gray-700 ">Tgl: <span class="italic">{{ $dateArticle }}</span> </small>
        <p class="text-xs line-clamp-2 text-gray-500">{{ $subArticle }}</p>
    </div>
</article>
