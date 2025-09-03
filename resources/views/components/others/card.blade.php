@props([
    'title' => 'Title Card',
    'subtitle' => 'this is subtitle',
    'variant' => 'default',
    'actionButton' => false,
    'textButton' => 'Click!',
])

@php
    $variants = [
        'default' => 'bg-white text-gray-800',
        'success' => 'bg-[#8ABB6C] text-white',
        'warning' => 'bg-[#FEA405] text-white',
        'danger' => 'bg-[#B12C00] text-white',
        'info' => 'bg-[#239BA7] text-white',
    ];

    $variantClass = $variants[$variant] ?? $variants['default'];
@endphp


<div class="flex flex-col space-y-4 max-w-sm p-4 border border-gray-200 rounded-lg shadow {{ $variantClass }}">
    <div class="flex items-center gap-2">
        @if ($title)
            @isset($icon)
                <span>
                    {{ $icon }}
                </span>
            @endisset
            <h1 class="text-xl font-semibold ">{{ $title }}</h1>
        @endif
    </div>



    @if ($subtitle)
        <div>
            <p class="text-sm ">
                {{ $subtitle }}
            </p>
        </div>
    @endif


    @if ($actionButton)
        <div class="flex justify-end">

            <x-primary-button>{{ $textButton }}</x-primary-button>

        </div>
    @endif

</div>
