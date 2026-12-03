<?php

declare(strict_types=1);

namespace App\Http\Requests\ItineraryDay;

class UpdateItineraryDayRequest extends ItineraryDayRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record !== null && $user->can('update', $record);
    }
}
