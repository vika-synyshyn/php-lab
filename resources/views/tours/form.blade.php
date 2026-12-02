<x-form.input
    name="title"
    label="Назва туру"
    type="text"
    :value="$tour->title ?? ''"
    minlength="3"
    maxlength="255"
    required
/>

<x-form.input
    name="duration_days"
    label="Тривалість (днів)"
    type="number"
    :value="$tour->duration_days ?? ''"
    min="1"
    max="4294967295"
    step="1"
    required
/>

<x-form.input
    name="base_price"
    label="Базова ціна"
    type="number"
    :value="$tour->base_price ?? ''"
    min="0"
    max="99999999.99"
    step="0.01"
    required
/>

<div class="mb-3">
    <label for="description" class="form-label">
        Опис туру
    </label>

    <textarea
        name="description"
        id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
    >{{ is_string(old('description', $tour->description ?? '')) ? old('description', $tour->description ?? '') : '' }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label for="manager" class="form-label">
        Менеджер
    </label>

    <input
        type="text"
        id="manager"
        class="form-control"
        value="{{ auth()->user()->full_name }}"
        readonly
    >
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">
        Категорія
    </label>

    <select
        name="category_id"
        id="category_id"
        class="form-select @error('category_id') is-invalid @enderror"
        required
    >
        <option value="">Оберіть категорію</option>

        @foreach ($categories as $category)
            <option
                value="{{ $category->id }}"
                @selected(old('category_id', $tour->category_id ?? '') == $category->id)
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label for="destination_id" class="form-label">
        Туристичний напрямок
    </label>

    <select
        name="destination_id"
        id="destination_id"
        class="form-select @error('destination_id') is-invalid @enderror"
        required
    >
        <option value="">Оберіть напрямок</option>

        @foreach ($destinations as $destination)
            <option
                value="{{ $destination->id }}"
                @selected(old('destination_id', $tour->destination_id ?? '') == $destination->id)
            >
                {{ $destination->country }},
                {{ $destination->city }}
            </option>
        @endforeach
    </select>

    @error('destination_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

@php
    $selectedHotels = session()->hasOldInput()
        ? (array) old('hotel_ids', [])
        : (isset($tour)
            ? $tour->hotels->pluck('id')->toArray()
            : []);
@endphp

<div class="mb-3">
    <label class="form-label d-block">
        Готелі
    </label>

    @foreach ($hotels as $hotel)
        <div class="form-check form-check-inline">
            <input
                type="checkbox"
                class="form-check-input"
                name="hotel_ids[]"
                id="hotel_{{ $hotel->id }}"
                value="{{ $hotel->id }}"
                @checked(in_array($hotel->id, $selectedHotels))
            >

            <label
                for="hotel_{{ $hotel->id }}"
                class="form-check-label"
            >
                {{ $hotel->name }}
            </label>
        </div>
    @endforeach

    @error('hotel_ids')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

    @error('hotel_ids.*')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror
</div>