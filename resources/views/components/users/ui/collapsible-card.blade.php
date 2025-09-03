@props([
    'title' => 'Card Title',
    'open' => false,
    'disabled' => false,
])

@php
    // Unique id for a11y relations
    $uid = 'cc-' . uniqid();
    $baseCard = 'w-full rounded-2xl border bg-white shadow-sm';
    $headerBtn =
        'w-full flex items-center justify-between gap-3 p-4 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-emerald-500 rounded-lg';
    $titleCls = 'text-sm sm:text-base font-semibold';
    $iconWrap = 'shrink-0 inline-flex items-center justify-center h-6 w-6 rounded-full border text-emerald-600';
    $bodyCls = 'px-4 pb-4 text-sm sm:text-base';
@endphp

<div x-data="{ open: {{ $open ? 'true' : 'false' }} }" class="{{ $baseCard }}" {{ $attributes }}>
    <button type="button" class="{{ $headerBtn }}" :aria-expanded="open.toString()"
        aria-controls="{{ $uid }}-panel" @click="if (!{{ $disabled ? 'true' : 'false' }}) open = !open"
        @keyup.enter.space.prevent="if (!{{ $disabled ? 'true' : 'false' }}) open = !open"
        {{ $disabled ? 'disabled aria-disabled=true' : '' }}>
        <span class="{{ $titleCls }}">{{ $title }}</span>


        <span class="{{ $iconWrap }}" aria-hidden="true">
            {{-- Chevron icon --}}
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" class="h-4 w-4 transition-transform duration-200"
                :class="open ? 'rotate-180' : 'rotate-0'">
                <path d="M6 9l6 6 6-6" />
            </svg>
        </span>
    </button>


    <div id="{{ $uid }}-panel" x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1" class="{{ $bodyCls }}">
        {{ $slot }}
    </div>
</div>
