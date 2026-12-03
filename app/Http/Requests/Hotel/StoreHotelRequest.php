<?php

declare(strict_types=1);

namespace App\Http\Requests\Hotel;

use App\Models\Hotel;

class StoreHotelRequest extends HotelRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Hotel::class) ?? false;
    }
}
