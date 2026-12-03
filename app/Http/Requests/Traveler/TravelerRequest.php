<?php

declare(strict_types=1);

namespace App\Http\Requests\Traveler;

use App\Http\Requests\BaseRequest;
use App\Models\Traveler;
use Illuminate\Validation\Rule;

abstract class TravelerRequest extends BaseRequest
{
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

    protected function record(): ?Traveler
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
            'birth_date.before_or_equal' => 'Дата народження не може бути в майбутньому.',
        ] + parent::messages();
    }
}
