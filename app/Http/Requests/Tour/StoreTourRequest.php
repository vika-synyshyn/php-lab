<?php

declare(strict_types=1);

namespace App\Http\Requests\Tour;

use App\Models\Tour;

class StoreTourRequest extends TourRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Tour::class) ?? false;
    }
}
