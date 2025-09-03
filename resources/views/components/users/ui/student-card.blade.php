@props(['name', 'nisn', 'photo' => null, 'detailUrl' => '#'])

{{-- RENDER --}}
<div class="max-w-sm rounded-xl border shadow p-4 bg-white flex items-center gap-4">
    <div class="flex-shrink-0">
        @if ($photo)
            <img src="{{ $photo }}" alt="Foto {{ $name }}" class="w-16 h-16 rounded-full object-cover">
        @else
            <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5.121 17.804A8.966 8.966 0 0112 15c2.21 0 4.21.803 5.879 2.121M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        @endif
    </div>

    <div class="flex-1">
        <h3 class="text-lg font-semibold text-gray-800">{{ $name }}</h3>
        <p class="text-sm text-gray-600">NISN: {{ $nisn }}</p>

        <x-users.ui.user-button size="sm" href="{{ $detailUrl }}"
            class="mt-2 inline-block px-3 py-1.5 text-sm rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
            Lihat Detail
        </x-users.ui.user-button>
    </div>
</div>
