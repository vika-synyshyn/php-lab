<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', Payment::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'booking_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:bookings,id',
            ],

            'amount' => [
                'bail', 'required', 'numeric',
                'decimal:0,2', 'min:0.01',
                'max:99999999.99',
            ],

            'method' => [
                'bail', 'required', 'string',
                Rule::in(Payment::METHODS),
            ],

            'status' => [
                'bail', 'required', 'string',
                Rule::in(Payment::STATUSES),
            ],

            'paid_at' => [
                'bail',
                'required_if:status,paid,refunded',
                'nullable',
                'date_format:Y-m-d\TH:i',
            ],
        ];
    }

    private function record(): ?Payment
    {
        $record = $this->route('payment');

        if ($record === null) {
            return null;
        }

        return $record instanceof Payment
            ? $record
            : Payment::findOrFail($record);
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
            'paid_at.required_if' => 'Для цього статусу необхідно вказати дату оплати.',
        ];
    }
}
