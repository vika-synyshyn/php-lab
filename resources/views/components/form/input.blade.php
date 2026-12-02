@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

@php
    $inputValue = $type === 'password' ? '' : old($name, $value);

    if ($inputValue instanceof \DateTimeInterface) {
        $inputValue = $inputValue->format(
            $type === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d'
        );
    }

    if (!is_scalar($inputValue)) {
        $inputValue = '';
    }
@endphp

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $inputValue }}"
        {{ $attributes->class([
            'form-control',
            'is-invalid' => $errors->has($name)
        ]) }}
    >

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
