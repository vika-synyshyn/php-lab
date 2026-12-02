<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Hotel;
use Illuminate\Foundation\Http\FormRequest;

class HotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', Hotel::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:255'],

            'stars' => [
                'bail', 'required', 'integer', 'min:1', 'max:5',
            ],

            'address' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'destination_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:destinations,id',
            ],
        ];
    }

    private function record(): ?Hotel
    {
        $record = $this->route('hotel');

        if ($record === null) {
            return null;
        }

        return $record instanceof Hotel
            ? $record
            : Hotel::findOrFail($record);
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
            'stars.min' => 'Готель повинен мати від 1 до 5 зірок.',
            'stars.max' => 'Готель повинен мати від 1 до 5 зірок.',
        ];
    }
}
