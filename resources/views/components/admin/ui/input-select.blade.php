@props([
    'label' => 'Select',
    'name' => 'select',
    'options' => [],
    'selected' => null,
])

<div class="relative flex w-full flex-col gap-1">
    <label for="{{ $name }}" class="w-fit pl-0.5 text-sm font-semibold text-gray-600 ">{{ $label }}</label>

    <select id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge([
            'class' =>
                'max-w-md appearance-none rounded border border-outline px-4 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-75',
        ]) }}>
        <option value="">Pilih</option>

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected($selected == $value)>{{ $text }}</option>
        @endforeach
    </select>
</div>
