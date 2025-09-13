@props([
    'titleHistory' => 'Title History',
    'transferDates' => '22-2-2025',
    'nominalTransfer' => 0,
    'status' => 'pending', // default status
    'detailUrl' => '#', // default link detail
])

@php
    $statusConfig = [
        'pending' => [
            'color' => 'bg-blue-500',
            'text' => 'Menunggu',
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9V9h2v4zm0-6H9V5h2v2z"/></svg>',
        ],
        'verified' => [
            'color' => 'bg-green-500',
            'text' => 'Diterima',
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>',
        ],
        'rejected' => [
            'color' => 'bg-red-500',
            'text' => 'Ditolak',
            'icon' =>
                '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.536-10.95a1 1 0 00-1.414-1.414L10 8.586 7.879 6.465a1 1 0 10-1.414 1.414L8.586 10l-2.121 2.121a1 1 0 101.414 1.414L10 11.414l2.121 2.121a1 1 0 001.414-1.414L11.414 10l2.122-2.121z" clip-rule="evenodd"/></svg>',
        ],
    ];

    $current = $statusConfig[$status] ?? $statusConfig['pending'];
@endphp

<a href="{{ $detailUrl }}" class="block">
    <div
        class="w-full flex justify-between gap-2 rounded-lg border shadow px-4 py-2 items-center hover:bg-gray-50 transition">
        {{-- Status Icon --}}
        <div class="flex items-center justify-center w-8 h-8 rounded-full {{ $current['color'] }} bg-opacity-10">
            {!! $current['icon'] !!}
        </div>

        {{-- Title & Subtitle --}}
        <div class="flex flex-col flex-1 pl-1">
            <small class="font-medium line-clamp-1">{{ $titleHistory }}</small>
            <small>
                Rp{{ number_format($nominalTransfer, 0, ',', '.') }}
            </small>
            <small>{{ $current['text'] }} - <span>
                    {{ $transferDates ? \Carbon\Carbon::parse($transferDates)->format('d M Y, H:i') : '-' }}</span></small>
        </div>

        {{-- Date --}}
        <div class="text-end text-wrap">
            <small class="text-emerald-600 font-semibold">Lihat</small>
        </div>
    </div>
</a>
