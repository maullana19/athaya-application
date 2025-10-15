@props([
    'label' => 'Input Label',
    'id' => null,
    'name' => null,
    'type' => 'text',
])

@php
    $name = $name ?? 'input_' . uniqid();
    $id = $id ?? $name;
@endphp

<div class="flex w-full flex-col gap-1">
    <label for="{{ $id }}" class="w-fit pl-0.5 text-sm font-semibold text-gray-600">
        {{ $label }}
    </label>
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-75']) }} />
</div>
