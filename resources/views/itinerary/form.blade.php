<x-form.select
    name="tour_id"
    label="Туристична пропозиція"
    :options="$tours->pluck('title', 'id')->toArray()"
    :value="$day->tour_id ?? ''"
    required
/>

<x-form.input
    name="day_number"
    label="Номер дня"
    type="number"
    :value="$day->day_number ?? ''"
    min="1"
    max="4294967295"
    step="1"
    required
/>

<x-form.input
    name="title"
    label="Назва дня подорожі"
    :value="$day->title ?? ''"
    maxlength="255"
    required
/>

<div class="mb-3">
    <label for="activities" class="form-label">
        Заплановані заходи
    </label>

    <textarea
        name="activities"
        id="activities"
        rows="4"
        class="form-control @error('activities') is-invalid @enderror"
        required
    >{{ is_string(old('activities', $day->activities ?? '')) ? old('activities', $day->activities ?? '') : '' }}</textarea>

    @error('activities')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
