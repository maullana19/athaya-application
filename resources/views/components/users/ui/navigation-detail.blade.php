@props([
    'titleCenter' => 'Detail',
    'backUrl' => null,
])

<div class="relative w-full max-w-lg mx-auto flex items-center justify-between">

    <div class="flex items-center gap-1">
        <x-users.ui.user-button href="{{ $backUrl }}" variant="secondary" iconOnly>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m14 7l-5 5l5 5" />
            </svg>
        </x-users.ui.user-button>

        <h1 class="font-medium text-md flex-1 text-gray-600">
            {{ $titleCenter }}
        </h1>
    </div>

    {{-- Menu Titik 3 --}}
    <div x-data="{ open: false }" class="relative">
        <x-users.ui.user-button type="button" variant="secondary" iconOnly @click="open = !open">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 16 16">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="1.5">
                        <circle cx="8" cy="2.5" r=".75" />
                        <circle cx="8" cy="8" r=".75" />
                        <circle cx="8" cy="13.5" r=".75" />
                    </g>
                </svg>
            </span>
        </x-users.ui.user-button>

        <div x-show="open" x-transition.opacity @click.outside="open = false"
            class="absolute right-2 mt-2 bg-white shadow-lg p-4 rounded-lg w-56 z-50">
            {{ $slot }}
        </div>
    </div>
</div>
