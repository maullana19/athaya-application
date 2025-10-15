@props(['message', 'subtext' => null, 'actionText' => null, 'actionUrl' => null])

<div class="flex flex-col items-center text-center text-gray-500 py-6">
    <div class="mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor"
                d="M11 9h2V7h-2m1 13c-4.41 0-8-3.59-8-8s3.59-8 8-8s8 3.59 8 8s-3.59 8-8 8m0-18A10 10 0 0 0 2 12a10 10 0 0 0 10 10a10 10 0 0 0 10-10A10 10 0 0 0 12 2m-1 15h2v-6h-2z" />
        </svg>
    </div>
    <p class="text-sm font-semibold">{{ $message }}</p>
    @if ($subtext)
        <p class="text-xs mt-1">{{ $subtext }}</p>
    @endif
    @if ($actionText && $actionUrl)
        <x-users.ui.user-button class="mt-4" href="{{ $actionUrl }}">
            {{ $actionText }}
        </x-users.ui.user-button>
    @endif
</div>
