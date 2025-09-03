@props([
    'title' => 'Title Card',
    'value' => '0',
    'subtitle' => false,
])

<div class="rounded-2xl bg-white border border-gray-200 bg-red p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-800">
        @isset($icon)
            {{ $icon }}
        @endisset

    </div>

    <div class="mt-3 flex items-end justify-between">
        <div>
            <span class="text-sm  dark:text-gray-400">{{ $title }}</span>
            <h4 class="mt-2 text-title-xs font-semibold dark:text-white/90">
                {{ $value }}
            </h4>
        </div>

        @if ($subtitle)
            <span
                class="flex items-center gap-1 rounded-full bg-success-50 py-0.5 pl-2 pr-2.5 text-sm font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                {{ $subtitle }}
            </span>
        @endif

    </div>
</div>
