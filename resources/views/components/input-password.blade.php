@props(['name' => 'password', 'label' => null, 'placeholder' => '', 'required' => true])

<div x-data="{ show: false }" class="relative">
    @if ($label)
        <label class="block text-sm font-medium text-gray-800 mb-1">{{ $label }}</label>
    @endif

    <input :type="show ? 'text' : 'password'" name="{{ $name }}" id="{{ $name }}"
        placeholder="{{ $placeholder }}" autocomplete="{{ $name === 'password' ? 'current-password' : 'new-password' }}"
        {{ $required ? 'required' : '' }}
        class="block w-full pr-12 px-3 py-2 border rounded-md focus:outline-none focus:ring-emerald-500">

    <!-- Toggle button -->
    <button type="button" x-on:click="show = !show" x-bind:aria-pressed="show.toString()"
        class="absolute top-6 right-0 mr-2 flex items-center justify-center bg-transparent p-2"
        style="min-width:40px; min-height:40px;" aria-label="Toggle password visibility">
        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24" fill="none"
            stroke="currentColor">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24" fill="none"
            stroke="currentColor">
            <path d="M3 3l18 18"></path>
            <path d="M10.58 10.58a3 3 0 004.24 4.24"></path>
            <path d="M2 12s4-7 10-7c2.09 0 4.06.6 5.8 1.63"></path>
            <path d="M21.53 16.11C20.06 17.28 17.73 18 14 18c-6 0-10-6-10-6 1.35-2.27 3.75-4 6-4"></path>
        </svg>
    </button>
</div>
