@props([
    'name',
    'label',
    'options',
    'value' => ''
])

@php
    $selectedValue = old($name, $value);
    $selectedValue = is_scalar($selectedValue)
        ? (string) $selectedValue : '';
@endphp

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->class([
            'form-select',
            'is-invalid' => $errors->has($name)
        ]) }}
    >
        <option value="">Оберіть значення</option>

        @foreach ($options as $key => $option)
            <option value="{{ $key }}"
                @selected($selectedValue === (string) $key)>
                {{ $option }}
            </option>
        @endforeach
    </select>

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
