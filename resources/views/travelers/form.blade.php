<x-form.input
    name="first_name"
    label="Ім’я"
    :value="$traveler->first_name ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="last_name"
    label="Прізвище"
    :value="$traveler->last_name ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="birth_date"
    label="Дата народження"
    type="date"
    :value="$traveler->birth_date ?? ''"
    :max="now()->toDateString()"
    required
/>

<x-form.select
    name="booking_id"
    label="Бронювання"
    :options="$bookings->pluck('booking_code', 'id')->toArray()"
    :value="$traveler->booking_id ?? ''"
    required
/>
