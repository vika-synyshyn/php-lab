<?php

declare(strict_types=1);

namespace App\Http\Requests\TourModeration;

use App\Models\TourModerationRecord;

class StoreTourModerationRequest extends TourModerationRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', TourModerationRecord::class) ?? false;
    }
}
