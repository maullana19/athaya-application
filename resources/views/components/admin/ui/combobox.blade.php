<div x-data="comboboxComponent({
    options: @js($options),
    name: '{{ $name }}',
    label: '{{ $label }}'
})" class="w-full flex flex-col gap-1" x-on:keydown="highlightFirstMatchingOption($event.key)"
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <label :for="name" class="w-fit pl-0.5 text-sm font-semibold text-gray-600" x-text="label"></label>
    <div class="relative bg-white">
        <!-- Trigger button -->
        <button type="button" role="combobox"
            class="inline-flex w-full items-center justify-between gap-2 whitespace-nowrap border px-4 py-2 text-sm font-medium capitalize tracking-wide transition hover:opacity-75 rounded"
            aria-haspopup="listbox" :aria-controls="name + 'List'" @click="isOpen = ! isOpen"
            @keydown.down.prevent="openedWithKeyboard = true" @keydown.enter.prevent="openedWithKeyboard = true"
            @keydown.space.prevent="openedWithKeyboard = true" :aria-label="setLabelText()"
            :aria-expanded="isOpen || openedWithKeyboard">
            <span class="text-sm w-full font-normal text-start overflow-hidden text-ellipsis whitespace-nowrap"
                x-text="setLabelText()"></span>
            <!-- Chevron -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                <path fill-rule="evenodd"
                    d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                    clip-rule="evenodd" />
            </svg>
        </button>

        <!-- Hidden input -->
        <input :id="name" :name="name" type="text" x-ref="hiddenTextField" hidden />

        <!-- Options -->
        <ul x-cloak x-show="isOpen || openedWithKeyboard" :id="name + 'List'"
            class="absolute z-10 left-0 top-11 flex max-h-64 w-full flex-col overflow-y-auto border bg-gray-100 shadow-lg py-1.5 rounded"
            role="listbox" @click.outside="isOpen = false, openedWithKeyboard = false"
            @keydown.down.prevent="$focus.wrap().next()" @keydown.up.prevent="$focus.wrap().previous()" x-transition
            x-trap="openedWithKeyboard">

            <template x-for="(item, index) in options" :key="item.value">
                <li role="option">
                    <label class="flex items-center gap-2 px-4 py-3 text-sm font-medium" :for="name + 'Option' + index">
                        <div class="relative flex items-center">
                            <input type="checkbox"
                                class="combobox-option peer relative size-4 appearance-none border rounded-sm"
                                @change="handleOptionToggle($el)"
                                @keydown.enter.prevent="$el.checked = ! $el.checked; handleOptionToggle($el)"
                                :value="item.value" :id="name + 'Option' + index" />
                            <!-- Checkmark -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor"
                                fill="none" stroke-width="4"
                                class="pointer-events-none invisible absolute left-1/2 top-1/2 size-3 -translate-x-1/2 -translate-y-1/2 text-on-primary peer-checked:visible"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <span x-text="item.label"></span>
                    </label>
                </li>
            </template>

        </ul>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function comboboxComponent({
                options = [],
                name = 'options',
                label = 'Pilih Opsi'
            }) {
                return {
                    options,
                    isOpen: false,
                    openedWithKeyboard: false,
                    selectedOptions: [],
                    name,
                    label,

                    setLabelText() {
                        if (this.selectedOptions.length === 0) {
                            return 'Please Select';
                        }

                        const labels = this.options
                            .filter(opt => this.selectedOptions.includes(opt.value.toString()))
                            .map(opt => opt.label);

                        return labels.join(', ');
                    },


                    highlightFirstMatchingOption(pressedKey) {
                        if (pressedKey === 'Enter') return;
                        const option = this.options.find((item) =>
                            item.label.toLowerCase().startsWith(pressedKey.toLowerCase()),
                        );
                        if (option) {
                            const index = this.options.indexOf(option);
                            const allOptions = document.querySelectorAll('.combobox-option');
                            if (allOptions[index]) {
                                allOptions[index].focus();
                            }
                        }
                    },

                    handleOptionToggle(option) {
                        if (option.checked) {
                            this.selectedOptions.push(option.value);
                        } else {
                            this.selectedOptions = this.selectedOptions.filter((opt) => opt !== option.value);
                        }
                        this.$refs.hiddenTextField.value = this.selectedOptions;
                    },
                };
            }
        </script>
    @endpush

@endonce
