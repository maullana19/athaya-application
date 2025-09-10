@props([
    'titleCenter' => 'Detail',
    'backUrl' => null, // opsional, kalau null tombol back tidak muncul
])

{{-- Header --}}
<div class="relative flex items-center">
    {{-- Tombol Back (opsional) --}}
    @if ($backUrl)
        <div class="absolute left-0">
            <x-users.ui.user-button href="{{ $backUrl }}" iconOnly>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m14 7l-5 5l5 5" />
                </svg>
            </x-users.ui.user-button>
        </div>
    @endif

    {{-- Judul Tengah --}}
    <h1 class="mx-auto font-semibold text-lg text-gray-100">
        {{ $titleCenter }}
    </h1>

    {{-- Menu Titik 3 --}}
    <div x-data="{ open: false }" class="absolute right-0">
        <x-users.ui.user-button type="button" iconOnly @click="open = !open">
            ⋮
        </x-users.ui.user-button>

        <div x-show="open" x-transition.opacity @click.outside="open = false"
            class="absolute right-2 mt-2 bg-white shadow-lg p-4 rounded-lg w-48 z-20">
            {{ $slot }}
        </div>
    </div>
</div>
