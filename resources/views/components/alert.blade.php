@php
    $styles = [
        'success' => [
            'border' => 'border-green-500',
            'bg' => 'bg-green-50',
            'icon_color' => 'text-green-500',
        ],
        'error' => [
            'border' => 'border-red-500',
            'bg' => 'bg-red-50',
            'icon_color' => 'text-red-500',
        ],
    ];

    $s = $styles[$variant] ?? $styles['success'];
@endphp

<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
    class="rounded-xl border {{ $s['border'] }} {{ $s['bg'] }} p-4 my-2">
    <div class="flex items-start gap-3">
        <div class="-mt-0.5 {{ $s['icon_color'] }}">
            {{-- Ikon bisa diganti sesuai variant --}}
            <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M3.7 12C3.7 7.4 7.4 3.7 12 3.7C16.6 3.7 20.3 7.4 20.3 12C20.3 16.6 16.6 20.3 12 20.3C7.4 20.3 3.7 16.6 3.7 12ZM15.6 10.7C16 10.4 16 9.8 15.6 9.5C15.3 9.1 14.7 9.1 14.3 9.5L11.2 12.6L9.65 11.1C9.3 10.7 8.73 10.7 8.38 11.1C8.03 11.4 8.03 12 8.38 12.4L10.55 14.53C10.72 14.7 10.95 14.8 11.19 14.8C11.43 14.8 11.66 14.7 11.83 14.53L15.6 10.74Z" />
            </svg>
        </div>

        <div>
            @if ($title)
                <h4 class="mb-1 text-sm font-semibold text-gray-800 ">
                    {{ $title }}
                </h4>
            @endif

            <p class="text-sm text-gray-500 ">
                {{ $message }}
            </p>

            {{ $slot }}
        </div>
    </div>
</div>
