<?php

declare(strict_types=1);

namespace App\Http\Requests\Payment;

use App\Models\Payment;

class StorePaymentRequest extends PaymentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Payment::class) ?? false;
    }
}
