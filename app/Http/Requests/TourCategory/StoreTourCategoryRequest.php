<?php

declare(strict_types=1);

namespace App\Http\Requests\TourCategory;

use App\Models\TourCategory;

class StoreTourCategoryRequest extends TourCategoryRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', TourCategory::class) ?? false;
    }
}
