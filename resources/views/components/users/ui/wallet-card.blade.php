@props([
    'nameBank' => 'Name Bank',
    'accountNumber' => '000000000',
    'accountName' => 'Who?',
])

<div x-data="{ copied: false }"
    class="w-full max-w-sm bg-gradient-to-r from-emerald-500 via-green-500 to-emerald-600 text-white rounded-2xl shadow-lg p-5 flex flex-col justify-between">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-bold tracking-wide uppercase">{{ $nameBank }}</h2>

        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
            <g fill="none" stroke="currentColor" stroke-width="1.5">
                <path
                    d="M2 12c0-3.771 0-5.657 1.172-6.828S6.229 4 10 4h4c3.771 0 5.657 0 6.828 1.172S22 8.229 22 12s0 5.657-1.172 6.828S17.771 20 14 20h-4c-3.771 0-5.657 0-6.828-1.172S2 15.771 2 12Z" />
                <path stroke-linecap="round" d="M10 16H6m8 0h-1.5M2 10h20" />
            </g>
        </svg>
    </div>

    <!-- Account Number -->
    <div class="mt-6 flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-gray-100">No. Rekening</p>
            <p class="text-xl font-semibold tracking-widest">{{ $accountNumber }}</p>
        </div>
        <button
            @click="navigator.clipboard.writeText('{{ $accountNumber }}'); copied = true; setTimeout(() => copied = false, 2000)"
            class="ml-2 px-3 py-1 text-sm bg-white/20 hover:bg-white/30 rounded-lg transition">
            <span x-show="!copied">Salin</span>
            <span x-show="copied" x-cloak>✔ Tersalin</span>
        </button>
    </div>

    <!-- Account Name -->
    <div class="mt-4">
        <p class="text-xs uppercase tracking-wider text-gray-100">A.N </p>
        <p class="text-lg font-medium">{{ $accountName }}</p>
    </div>
</div>
