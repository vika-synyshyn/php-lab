<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Traveler;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TravelerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', Traveler::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'booking_id' => [
                'bail', 'required', 'integer',
                'min:1',
                Rule::exists('bookings', 'id')->where(function ($query) {
                    if ($this->user()->role === 'customer') {
                        $query->where('user_id', $this->user()->id);
                    }
                }),
            ],

            'first_name' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'last_name' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'birth_date' => [
                'bail', 'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
        ];
    }

    private function record(): ?Traveler
    {
        $record = $this->route('traveler');

        if ($record === null) {
            return null;
        }

        return $record instanceof Traveler
            ? $record
            : Traveler::findOrFail($record);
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
            'birth_date.before_or_equal' => 'Дата народження не може бути в майбутньому.',
        ];
    }
}
