<x-form.select
    name="tour_id"
    label="Туристична пропозиція"
    :options="$tours->pluck('title', 'id')->toArray()"
    :value="$departure->tour_id ?? ''"
    required
/>

<x-form.input
    name="departure_date"
    label="Дата виїзду"
    type="date"
    :value="$departure->departure_date ?? ''"
    required
/>

<x-form.input
    name="capacity"
    label="Загальна кількість місць"
    type="number"
    :value="$departure->capacity ?? ''"
    min="1"
    max="4294967295"
    step="1"
    required
/>

<x-form.input
    name="available_places"
    label="Доступні місця"
    type="number"
    :value="$departure->available_places ?? ''"
    min="0"
    max="4294967295"
    step="1"
    required
/>

<x-form.input
    name="price"
    label="Ціна"
    type="number"
    :value="$departure->price ?? ''"
    min="0"
    max="99999999.99"
    step="0.01"
    required
/>

<x-form.select
    name="status"
    label="Статус"
    :options="[
        'scheduled' => 'Заплановано',
        'completed' => 'Завершено',
        'cancelled' => 'Скасовано'
    ]"
    :value="$departure->status ?? 'scheduled'"
    required
/>
