@props([
    'label' => 'Text Area',
    'name' => 'textarea',
    'rows' => 2,
    'placeholder' => '',
    'value' => null,
])

<div class="flex w-full max-w-md flex-col gap-1">
    <label for="{{ $name }}" class="w-fit pl-0.5 text-sm font-semibold text-gray-600">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded border border-outline bg-surface-alt px-2.5 py-2 text-sm
                                                focus-visible:outline-2 focus-visible:outline-offset-2
                                                disabled:cursor-not-allowed disabled:opacity-75',
        ]) }}>{{ old($name, $value) }}</textarea>
</div>
