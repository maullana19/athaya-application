@props([
    'userNames' => '',
])


<x-users.ui.card-default>
    <div class="flex items-center gap-3 justify-between">
        <div class="flex gap-2 items-center">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" class="size-8 text-gray-700" viewBox="0 0 24 24">
                    <circle cx="12" cy="6" r="4" fill="currentColor" />
                    <path fill="currentColor"
                        d="M20 17.5c0 2.485 0 4.5-8 4.5s-8-2.015-8-4.5S7.582 13 12 13s8 2.015 8 4.5" />
                </svg>
            </span>
            <div class="flex flex-col">
                <h3 class="font-medium text-sm">Halo Bpk/ibu, <span class="text-emerald-700">{{ $userNames }}</span>
                </h3>
                <small class="text-gray-600">Semoga hari anda menyenangkan.</small>
            </div>
        </div>
        <div>
            <x-users.ui.notifications-bells :notifications="Auth::user()->notifications()->latest()->take(10)->get()" />
        </div>
    </div>
</x-users.ui.card-default>
