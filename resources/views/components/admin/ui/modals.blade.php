@props(['name'])

<div x-data="{ modalIsOpen: false, item: null }" x-on:open-{{ $name }}.window="modalIsOpen = true; item = $event.detail.item;"
    x-on:close-{{ $name }}.window="modalIsOpen = false; item = null;" x-cloak class="">
    <div x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
        x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-md ">
        <div x-show="modalIsOpen" x-transition
            class="bg-white rounded shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
