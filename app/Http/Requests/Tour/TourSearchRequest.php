<?php

declare(strict_types=1);

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;

class TourSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'destination_id' => ['nullable', 'integer', 'min:1', 'exists:destinations,id'],
            'max_price' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination_id.exists' => 'Обраний напрямок не існує.',
            '*.integer' => 'Значення повинно бути цілим числом.',
            '*.numeric' => 'Значення повинно бути числом.',
            '*.decimal' => 'Допустимо не більше двох десяткових знаків.',
            '*.min' => 'Значення менше за допустимий мінімум.',
            '*.max' => 'Перевищено допустиме максимальне значення.',
        ];
    }
}
