<?php

declare(strict_types=1);

namespace App\Http\Requests\TourDeparture;

use App\Models\TourDeparture;

class StoreTourDepartureRequest extends TourDepartureRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', TourDeparture::class) ?? false;
    }
}
