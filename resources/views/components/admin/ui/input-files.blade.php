@props([
    'label' => 'Upload File',
    'name' => 'file',
    'accept' => '', // contoh: image/*, .pdf, .docx
    'hint' => null,
])

<div x-data="{
    previewUrl: null,
    previewFile(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            this.previewUrl = null;
            return;
        }
        this.previewUrl = URL.createObjectURL(file);
    }
}" class="relative flex w-full max-w-sm flex-col gap-2">

    <label for="{{ $name }}" class="w-fit pl-0.5 text-sm font-semibold text-gray-700">{{ $label }}</label>

    <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $accept }}"
        {{ $attributes->merge([
            'class' => 'w-full overflow-clip rounded border border-gray-700
                                                                        text-sm
                                                                        file:mr-4 file:border-none file:px-4 file:py-2
                                                                        file:font-medium file:text-black
                                                                        focus-visible:outline-2 focus-visible:outline-offset-2
                                                                        disabled:cursor-not-allowed disabled:opacity-75',
            '@change' => 'previewFile($event)',
        ]) }} />

    <!-- Preview -->
    <template x-if="previewUrl">
        <img :src="previewUrl" alt="Preview" class="mt-2 w-32 h-32 object-cover rounded border" />
    </template>

    @if ($hint)
        <small class="pl-0.5 text-xs text-gray-600">{{ $hint }}</small>
    @endif
</div>
