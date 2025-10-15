@props([
    'title' => 'Notifikasi',
    'message' => null,
    'timestamp' => null,
    'link' => null,
    'read' => false,
])

<div class="border-b p-4 space-y-2 {{ $read ? 'opacity-30' : '' }}">
    <h2 class="text-sm font-semibold text-gray-700">{{ $title }}</h2>
    @if ($message)
        <p class="text-sm text-gray-600">{{ $message }}</p>
    @endif
    @if ($timestamp)
        <p class="text-xs text-gray-400">{{ $timestamp->format('d M Y H:i') }}</p>
    @endif

    {{-- Kalau link ada baru tampilkan tombol --}}
    @if ($link)
        <a href="{{ $link }}" class="text-sm text-blue-600 hover:underline">
            Lihat Detail
        </a>
    @endif
</div>
