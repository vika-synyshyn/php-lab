<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\TourDeparture;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', Booking::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'bail', 'required', 'integer', 'min:1',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],

            'tour_departure_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:tour_departures,id',
            ],

            'booking_code' => [
                'bail', 'required', 'string', 'max:255',
                Rule::unique('bookings', 'booking_code')
                    ->ignore($this->record()?->id),
            ],

            'group_size' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],
        ];
    }

    private function record(): ?Booking
    {
        $record = $this->route('booking') ?? $this->route('id');

        if ($record === null) {
            return null;
        }

        return $record instanceof Booking
            ? $record
            : Booking::findOrFail($record);
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role === 'customer') {
            $this->merge([
                'user_id' => $this->user()->id,
            ]);
        }
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('group_size')
                    || $validator->errors()->has('tour_departure_id')) {
                    return;
                }

                $departure = TourDeparture::with('tour')
                    ->find($this->input('tour_departure_id'));

                if (! $departure || $departure->tour?->status !== 'published') {
                    $validator->errors()->add(
                        'tour_departure_id',
                        'Обраний туристичний виїзд недоступний.'
                    );

                    return;
                }

                $booking = $this->record();
                $size = (int) $this->input('group_size');

                $sameDeparture = $booking !== null
                    && $booking->tour_departure_id === $departure->id;

                $needed = $sameDeparture
                    ? max(0, $size - $booking->group_size)
                    : $size;

                if (! $sameDeparture && $departure->status !== 'scheduled') {
                    $validator->errors()->add(
                        'tour_departure_id',
                        'Бронювання доступне лише для запланованого виїзду.'
                    );
                }

                if ($size > $departure->capacity
                    || $needed > $departure->available_places) {
                    $validator->errors()->add(
                        'group_size',
                        'Недостатньо доступних місць для бронювання.'
                    );
                }

                $priceInCents = (int) str_replace(
                    '.', '', (string) $departure->price
                );

                if ($priceInCents > intdiv(9999999999, $size)) {
                    $validator->errors()->add(
                        'group_size',
                        'Загальна сума перевищує допустиме значення.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Це поле є обов’язковим.',
            '*.string' => 'Значення повинно бути рядком.',
            '*.integer' => 'Значення повинно бути цілим числом.',
            '*.numeric' => 'Значення повинно бути числом.',
            '*.decimal' => 'Допустимо не більше двох десяткових знаків.',
            '*.exists' => 'Обраний запис не існує або недоступний.',
            '*.unique' => 'Таке значення вже існує.',
            '*.in' => 'Обрано недопустиме значення.',
            '*.date_format' => 'Некоректний формат дати або часу.',
            '*.min' => 'Значення менше за допустимий мінімум.',
            '*.max' => 'Перевищено допустиме максимальне значення.',
            '*.email' => 'Введіть коректну електронну адресу.',

        ];
    }
}
