<x-form.input
    name="booking_code"
    label="Код бронювання"
    :value="$booking->booking_code ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="group_size"
    label="Кількість туристів"
    type="number"
    :value="$booking->group_size ?? ''"
    min="1"
    max="4294967295"
    step="1"
    required
/>

@if(auth()->user()->role === 'manager')
    <x-form.select
        name="user_id"
        label="Клієнт"
        :options="$users->pluck('full_name', 'id')->toArray()"
        :value="$booking->user_id ?? ''"
        required
    />
@else
    <p>
        <strong>Клієнт:</strong>
        {{ auth()->user()->full_name }}
    </p>
@endif

<x-form.select
    name="tour_departure_id"
    label="Туристичний виїзд"
    :options="$departures->mapWithKeys(fn ($item) => [
        $item->id => 'Виїзд #'.$item->id.' — '.$item->price.' грн'
    ])->toArray()"
    :value="$booking->tour_departure_id ?? ''"
    required
/>

@isset($booking)
    <p>
        Поточна загальна сума:
        {{ $booking->total_amount }} грн
    </p>
@endisset

<p class="text-muted">
    Загальна сума розраховується автоматично.
</p>
