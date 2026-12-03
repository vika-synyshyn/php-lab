<?php

declare(strict_types=1);

namespace App\Http\Requests\Destination;

use App\Models\Destination;

class StoreDestinationRequest extends DestinationRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Destination::class) ?? false;
    }
}
