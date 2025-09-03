@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih salah satu',
])

<div>
    <select id="{{ $id ?? $name }}" name="{{ $name }}"
        {{ $attributes->merge([
            'class' =>
                'bg-white border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5',
        ]) }}>
        <option disabled {{ $selected ? '' : 'selected' }}>{{ $placeholder }}</option>

        @foreach ($options as $value => $label)
            <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>
