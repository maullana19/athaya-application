@props([
    'href' => url('/'),
    'subtitle' => null,
    'showIcon' => true,
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => ['title' => 'text-lg', 'subtitle' => 'text-[10px]', 'icon' => 'h-7 w-7', 'gap' => 'gap-2'],
        'md' => ['title' => 'text-xl', 'subtitle' => 'text-xs', 'icon' => 'h-9 w-9', 'gap' => 'gap-2.5'],
        'lg' => ['title' => 'text-2xl', 'subtitle' => 'text-sm', 'icon' => 'h-10 w-10', 'gap' => 'gap-3'],
    ];

    $sz = $sizes[$size] ?? $sizes['md'];
@endphp

<a href="{{ $href }}" class="inline-flex items-center {{ $sz['gap'] }} select-none"
    aria-label="Brand: Paud Athaya" {{ $attributes->merge(['class' => '']) }}>

    @if ($showIcon)
        <span
            class="shrink-0 {{ $sz['icon'] }} rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600
                     text-white grid place-items-center shadow-sm ring-1 ring-black/5">
            <span class="font-bold leading-none">PA</span>
        </span>
    @endif

    <span class="flex flex-col leading-tight">
        <span class="font-semibold {{ $sz['title'] }}">
            <span class="text-gray-700 ">Paud</span>
            <span class="text-emerald-700">Athaya</span>
        </span>

        @if ($subtitle)
            {{-- Sembunyikan sub judul di layar kecil, tampilkan ≥md --}}
            <span class="hidden md:inline text-gray-700 {{ $sz['subtitle'] }}">
                {{ $subtitle }}
            </span>
        @endif
    </span>
</a>
