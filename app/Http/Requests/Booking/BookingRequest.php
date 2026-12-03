<?php

declare(strict_types=1);

namespace App\Http\Requests\Booking;

use App\Http\Requests\BaseRequest;
use App\Models\Booking;
use Illuminate\Validation\Rule;

abstract class BookingRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'user_id' => [
                'bail', 'required', 'integer', 'min:1',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],

            'tour_departure_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:tour_departures,id',
            ],

            'booking_code' => [
                'bail', 'required', 'string', 'max:255',
                Rule::unique('bookings', 'booking_code')
                    ->ignore($this->record()?->id),
            ],

            'group_size' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],
        ];
    }

    protected function record(): ?Booking
    {
        return $this->route('booking');
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role === 'customer') {
            $this->merge([
                'user_id' => $this->user()->id,
            ]);
        }
    }
}
