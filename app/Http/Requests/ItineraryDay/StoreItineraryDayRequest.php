<?php

declare(strict_types=1);

namespace App\Http\Requests\ItineraryDay;

use App\Models\ItineraryDay;

class StoreItineraryDayRequest extends ItineraryDayRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ItineraryDay::class) ?? false;
    }
}
