@props([
    'titleHeading' => 'This is title',
    'subHeading' => 'This is subtitle',
    'nameUserHeading' => 'Username',
    'urlDetailUser' => '#',
])

<div class="w-full mb-6">
    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
        {{-- Top Row --}}
        <div class="flex justify-between items-center mb-3">
            <p class="text-sm font-medium text-gray-600">{{ $titleHeading }}</p>
            <a href="{{ $urlDetailUser }}" class="text-xs text-emerald-600 font-medium hover:underline transition">
                Lihat profil
            </a>
        </div>

        {{-- User Info --}}
        <div class="flex items-center gap-3">
            {{-- Icon User --}}
            <div class="flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M12 12q-1.65 0-2.825-1.175T8 8t1.175-2.825T12 4t2.825 1.175T16 8t-1.175 2.825T12 12m-8 8v-2.8q0-.85.438-1.562T5.6 14.55q1.55-.775 3.15-1.162T12 13t3.25.388t3.15 1.162q.725.375 1.163 1.088T20 17.2V20z" />
                </svg>
            </div>

            {{-- Text --}}
            <div>
                <h1 class="font-bold text-xl text-gray-800">{{ $nameUserHeading }}</h1>
                <p class="text-sm text-gray-500">{{ $subHeading }}</p>
            </div>
        </div>
    </div>
</div>
