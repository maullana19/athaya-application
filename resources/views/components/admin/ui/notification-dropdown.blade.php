@props([
    'notifications' => [],
])

<div x-data="{ open: false }" class="relative">
    {{-- Trigger Button --}}
    <button @click="open = !open" class="relative">
        <x-icon name="bell" class="w-6 h-6 text-gray-600" />
        @if (count($notifications))
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5">
                {{ count($notifications) }}
            </span>
        @endif
    </button>

    {{-- Dropdown Panel --}}
    <div x-show="open" @click.outside="open = false" x-transition
        class="absolute right-0 mt-2 w-80 bg-white border rounded-lg shadow-lg z-50 overflow-hidden">
        <div class="p-4 border-b font-semibold text-gray-700">
            Notifikasi Terbaru
        </div>

        <ul class="max-h-96 overflow-y-auto divide-y">
            @forelse ($notifications as $notif)
                <li class="p-3 hover:bg-gray-50">
                    <div class="flex items-start gap-2">
                        <x-icon :name="$notif->data['icon'] ?? 'bell'" class="w-5 h-5 text-gray-500 mt-1" />
                        <div class="flex-1 text-sm">
                            <p class="font-medium text-gray-800">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                            <p class="text-gray-600">{{ $notif->data['message'] ?? '' }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </li>
            @empty
                <li class="p-4 text-sm text-gray-500 text-center">
                    Tidak ada notifikasi.
                </li>
            @endforelse
        </ul>

        <div class="p-3 text-center border-t">
            <a href="#" class="text-sm text-blue-600 hover:underline font-medium">
                Lihat Semua
            </a>
        </div>
    </div>
</div>
