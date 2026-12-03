<?php

declare(strict_types=1);

namespace App\Http\Requests\Traveler;

use App\Models\Traveler;

class StoreTravelerRequest extends TravelerRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Traveler::class) ?? false;
    }
}
