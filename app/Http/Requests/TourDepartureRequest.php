<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\TourDeparture;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourDepartureRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', TourDeparture::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'tour_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:tours,id',
            ],

            'departure_date' => [
                'bail', 'required', 'date_format:Y-m-d',
            ],

            'capacity' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],

            'available_places' => [
                'bail', 'required', 'integer',
                'min:0', 'max:4294967295',
                'lte:capacity',
            ],

            'price' => [
                'bail', 'required', 'numeric',
                'decimal:0,2', 'min:0',
                'max:99999999.99',
            ],

            'status' => [
                'bail', 'required', 'string',
                Rule::in(TourDeparture::STATUSES),
            ],
        ];
    }

    private function record(): ?TourDeparture
    {
        $record = $this->route('departure');

        if ($record === null) {
            return null;
        }

        return $record instanceof TourDeparture
            ? $record
            : TourDeparture::findOrFail($record);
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
            'available_places.lte' => 'Доступних місць не може бути більше за загальну кількість.',
        ];
    }
}
