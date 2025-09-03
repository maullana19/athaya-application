@props([
    'title' => 'Title Card',
    'subtitle' => 'this is subtitle',
    'actionButton' => false,
    'textButton' => 'Click!',
])



<div
    class="flex flex-col gap-5 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:gap-6">
    <div class="overflow-hidden rounded-lg">
        <img src="src/images/cards/card-01.png" alt="card" class="overflow-hidden rounded-lg" />
    </div>

    <div>
        <h4 class="mb-1 text-theme-sm font-medium dark:text-white/90">
            {{ $title }}
        </h4>

        <p class="text-xs text-gray-500 dark:text-gray-400">
            {{ $subtitle }}
        </p>

        @if ($actionButton)
            <a href="#"
                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-3 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600">
                {{ $textButton }}
            </a>
        @endif


    </div>
</div>
