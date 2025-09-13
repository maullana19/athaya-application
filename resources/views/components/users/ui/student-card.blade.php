@props(['nameStudent', 'codeStudent', 'photoStudent' => null, 'detailUrl' => '#'])

{{-- RENDER --}}
<div class="w-full rounded-xl border p-4 bg-gray-50 flex items-center gap-4">
    <div class="flex-shrink-0">
        <img src="{{ !empty($photoStudent) ? $photoStudent : asset('images/no-images.jpg') }}"
            onerror="this.onerror=null; this.src='{{ asset('images/no-images.jpg') }}';" alt="Foto {{ $nameStudent }}"
            class="w-16 h-16 rounded-full object-cover">
    </div>

    <div class="flex-1">
        <h3 class="text-lg font-semibold text-gray-800">{{ $nameStudent }}</h3>
        <p class="text-sm text-gray-600">NIS : {{ $codeStudent }}</p>

        <div class="flex justify-end">
            <x-users.ui.user-button href="{{ $detailUrl }}" size="sm" variant="ghost">
                Lihat Detail
            </x-users.ui.user-button>
        </div>

    </div>
</div>
