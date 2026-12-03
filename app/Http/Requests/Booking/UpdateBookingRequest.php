<?php

declare(strict_types=1);

namespace App\Http\Requests\Booking;

use App\Models\Booking;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends BookingRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record !== null
            && $user->can('update', $record);
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => [
                'sometimes',
                'required',
                'string',
                Rule::in(Booking::STATUSES),
            ],
        ]);
    }
}
