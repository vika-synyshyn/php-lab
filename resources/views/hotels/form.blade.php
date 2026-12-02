<x-form.input
    name="name"
    label="Назва готелю"
    :value="$hotel->name ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="stars"
    label="Кількість зірок"
    type="number"
    :value="$hotel->stars ?? ''"
    min="1"
    max="5"
    step="1"
    required
/>

<x-form.input
    name="address"
    label="Адреса"
    :value="$hotel->address ?? ''"
    maxlength="255"
    required
/>

<x-form.select
    name="destination_id"
    label="Туристичний напрямок"
    :options="$destinations->mapWithKeys(fn ($item) =>
        [$item->id => $item->country.', '.$item->city])->toArray()"
    :value="$hotel->destination_id ?? ''"
    required
/>
