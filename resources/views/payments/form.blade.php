<x-form.select
    name="booking_id"
    label="Бронювання"
    :options="$bookings->pluck('booking_code', 'id')->toArray()"
    :value="$payment->booking_id ?? ''"
    required
/>

<x-form.input
    name="amount"
    label="Сума платежу"
    type="number"
    :value="$payment->amount ?? ''"
    min="0.01"
    max="99999999.99"
    step="0.01"
    required
/>

<x-form.select
    name="method"
    label="Спосіб оплати"
    :options="[
        'cash' => 'Готівка',
        'card' => 'Картка',
        'bank_transfer' => 'Банківський переказ'
    ]"
    :value="$payment->method ?? ''"
    required
/>

<x-form.select
    name="status"
    label="Статус"
    :options="[
        'pending' => 'Очікується',
        'paid' => 'Оплачено',
        'failed' => 'Помилка оплати',
        'refunded' => 'Кошти повернено',
        'cancelled' => 'Скасовано'
    ]"
    :value="$payment->status ?? 'pending'"
    required
/>

<x-form.input
    name="paid_at"
    label="Дата та час оплати"
    type="datetime-local"
    :value="$payment->paid_at ?? ''"
/>
