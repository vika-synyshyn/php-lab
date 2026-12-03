<?php

declare(strict_types=1);

namespace App\Http\Requests\Payment;

use App\Http\Requests\BaseRequest;
use App\Models\Payment;
use Illuminate\Validation\Rule;

abstract class PaymentRequest extends BaseRequest
{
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

    protected function record(): ?Payment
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
            'paid_at.required_if' => 'Для цього статусу необхідно вказати дату оплати.',
        ] + parent::messages();
    }
}
