<p>
    <strong>Тур:</strong> {{ $tour->title }}
</p>

@isset($record)
    <p>
        <strong>Модератор:</strong>
        {{ $record->moderator->full_name }}
    </p>
@endisset

<x-form.select
    name="decision"
    label="Рішення модерації"
    :options="[
        'approved' => 'Схвалено',
        'rejected' => 'Відхилено'
    ]"
    :value="$record->decision ?? ''"
    required
/>

<x-form.input
    name="reason"
    label="Причина рішення"
    :value="$record->reason ?? ''"
/>
