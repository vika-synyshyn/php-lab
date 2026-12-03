<?php

declare(strict_types=1);

namespace App\Http\Requests\Booking;

use App\Models\Booking;

class StoreBookingRequest extends BookingRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Booking::class) ?? false;
    }
}
