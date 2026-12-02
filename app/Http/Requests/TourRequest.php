<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Tour;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TourRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $tour = $this->route('tour')
            ?? $this->route('id');

        if ($tour === null) {
            return $user->can('create', Tour::class);
        }

        if (! $tour instanceof Tour) {
            $tour = Tour::findOrFail($tour);
        }

        return $user->can('update', $tour);
    }

    public function rules(): array
    {
        return [
            'title' => [
                'bail',
                'required',
                'string',
                'min:3',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'category_id' => [
                'bail',
                'required',
                'integer',
                'min:1',
                'exists:tour_categories,id',
            ],

            'destination_id' => [
                'bail',
                'required',
                'integer',
                'min:1',
                'exists:destinations,id',
            ],

            'duration_days' => [
                'bail',
                'required',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'base_price' => [
                'bail',
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:99999999.99',
            ],

            'hotel_ids' => [
                'sometimes',
                'array',
            ],

            'hotel_ids.*' => [
                'bail',
                'required',
                'integer',
                'min:1',
                'distinct',
                'exists:hotels,id',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('duration_days')) {
                    return;
                }

                $tour = $this->route('tour')
                    ?? $this->route('id');

                if ($tour === null) {
                    return;
                }

                if (! $tour instanceof Tour) {
                    $tour = Tour::findOrFail($tour);
                }

                if (
                    $tour->itineraryDays()
                        ->where(
                            'day_number',
                            '>',
                            $this->input('duration_days')
                        )
                        ->exists()
                ) {
                    $validator->errors()->add(
                        'duration_days',
                        'Тривалість туру не може бути меншою за останній день його програми.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Введіть назву туру.',

            'title.string' => 'Назва туру повинна бути рядком.',

            'title.min' => 'Назва повинна містити щонайменше 3 символи.',

            'title.max' => 'Назва не може перевищувати 255 символів.',

            'description.string' => 'Опис повинен бути текстом.',

            'category_id.required' => 'Оберіть категорію.',

            'category_id.integer' => 'Ідентифікатор категорії повинен бути цілим числом.',

            'category_id.exists' => 'Обрана категорія не існує.',

            'destination_id.required' => 'Оберіть туристичний напрямок.',

            'destination_id.integer' => 'Ідентифікатор напрямку повинен бути цілим числом.',

            'destination_id.exists' => 'Обраний напрямок не існує.',

            'duration_days.required' => 'Вкажіть тривалість туру.',

            'duration_days.integer' => 'Тривалість повинна бути цілим числом.',

            'duration_days.min' => 'Тривалість повинна становити щонайменше один день.',

            'duration_days.max' => 'Перевищено допустиме значення тривалості.',

            'base_price.required' => 'Вкажіть базову ціну.',

            'base_price.numeric' => 'Ціна повинна бути числом.',

            'base_price.decimal' => 'Ціна може містити не більше двох десяткових знаків.',

            'base_price.min' => 'Ціна не може бути від’ємною.',

            'base_price.max' => 'Перевищено максимальну допустиму ціну.',

            'hotel_ids.array' => 'Готелі повинні передаватися масивом.',

            'hotel_ids.*.integer' => 'Ідентифікатор готелю повинен бути цілим числом.',

            'hotel_ids.*.exists' => 'Обраний готель не існує.',

            'hotel_ids.*.distinct' => 'Один готель не можна вибирати кілька разів.',
        ];
    }
}
