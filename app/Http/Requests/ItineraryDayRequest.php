<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\ItineraryDay;
use App\Models\Tour;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ItineraryDayRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', ItineraryDay::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'tour_id' => [
                'bail', 'required', 'integer', 'min:1',
                Rule::exists('tours', 'id')
                    ->where('manager_id', $this->user()->id),
            ],

            'day_number' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],

            'title' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'activities' => [
                'bail', 'required', 'string',
            ],
        ];
    }

    private function record(): ?ItineraryDay
    {
        $record = $this->route('day');

        if ($record === null) {
            return null;
        }

        return $record instanceof ItineraryDay
            ? $record
            : ItineraryDay::findOrFail($record);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('tour_id')
                    || $validator->errors()->has('day_number')) {
                    return;
                }

                $tour = Tour::find($this->input('tour_id'));

                if (! $tour) {
                    $validator->errors()->add('tour_id', 'Тур не існує.');

                    return;
                }

                $number = (int) $this->input('day_number');

                if ($number > $tour->duration_days) {
                    $validator->errors()->add(
                        'day_number',
                        'Номер дня не може перевищувати тривалість туру.'
                    );
                }

                $query = ItineraryDay::where('tour_id', $tour->id)
                    ->where('day_number', $number);

                if ($record = $this->record()) {
                    $query->where('id', '!=', $record->id);
                }

                if ($query->exists()) {
                    $validator->errors()->add(
                        'day_number',
                        'Такий день уже існує у програмі туру.'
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
