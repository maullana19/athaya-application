@props([
    'id' => 'modal-' . uniqid(),
    'title' => 'Modal Title',
    'buttonText' => 'Open Modal',
    'saveText' => 'Save Changes',
    'showSave' => true,
    'action' => '',
    'method' => 'POST',
    'enctype' => '',
    'buttonType' => 'text', // text | icon
    'icon' => '', // optional SVG untuk icon mode
    'iconClass' => 'w-5 h-5', // styling default icon
])

<div x-data="{ modals: { '{{ $id }}': false } }">
    <!-- Button Open Modal -->

    @if ($buttonType === 'text')
        <x-button-primary @click="modals['{{ $id }}'] = true">
            {{ $buttonText }}
        </x-button-primary>
    @elseif($buttonType === 'icon')
        <button type="button" @click="modals['{{ $id }}'] = true"
            class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition">
            {!! $icon !!}
        </button>
    @endif

    <!-- Modal -->
    <div x-show="modals['{{ $id }}']" x-cloak
        class="fixed inset-0 flex items-center justify-center p-5 overflow-y-auto modal z-99999">
        <div class=" fixed inset-0 h-full w-full bg-gray-400/50 backdrop-blur-[32px]"></div>

        <div class="relative w-full max-w-[450px] mx-auto rounded-3xl bg-white p-6 dark:bg-gray-900 lg:p-10">

            <!-- Close Button -->
            <button @click="modals['{{ $id }}'] = false"
                class="absolute right-4 top-3 z-999 flex h-9.5 w-9.5 items-center justify-center rounded-full bg-gray-200 text-error-500 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white sm:right-6 sm:top-6 sm:h-11 sm:w-11">
                <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.04 16.54c-.39.39-.39 1.03 0 1.42.39.39 1.03.39 1.42 0L12 13.41l4.54 4.55c.39.39 1.03.39 1.42 0 .39-.39.39-1.03 0-1.42L13.41 12l4.55-4.54c.39-.39.39-1.03 0-1.42s-1.03-.39-1.42 0L12 10.59 7.46 6.04a.996.996 0 1 0-1.42 1.42L10.59 12l-4.55 4.54z" />
                </svg>
            </button>

            <!-- Modal Content -->
            <form action="{{ $action }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}"
                @if ($enctype) enctype="{{ $enctype }}" @endif>
                @csrf
                @if (in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
                    @method($method)
                @endif


                <h4 class="font-semibold text-gray-800 mb-7 text-title-sm dark:text-white/90">
                    {{ $title }}
                </h4>

                <div class="text-sm leading-6 text-gray-500 dark:text-gray-400">
                    {{ $slot }}
                </div>

                <div class="flex items-center justify-end w-full gap-3 mt-8">
                    @if ($showSave)
                        <x-button-primary type="submit" class="flex items-center gap-2">
                            {{ $saveText }} <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>

                        </x-button-primary>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
