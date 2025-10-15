@props(['items' => []])

<nav class="hidden md:inline-block text-sm font-medium " aria-label="breadcrumb">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach ($items as $item)
            <li class="flex items-center gap-1 @if ($loop->last) font-bold text-emerald-700 @endif"
                @if ($loop->last) aria-current="page" @endif>
                @if (!$loop->last)
                    <a href="{{ $item['url'] }}" class="">{{ $item['label'] }}</a>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" fill="none"
                        stroke-width="2" class="size-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                @else
                    {{ $item['label'] }}
                @endif
            </li>
        @endforeach
    </ol>
</nav>
