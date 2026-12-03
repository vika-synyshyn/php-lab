<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TourCategory;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TourCategoryService
{
    public function paginate(): LengthAwarePaginator
    {
        return TourCategory::withCount('tours')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function create(array $data): TourCategory
    {
        return TourCategory::create($data);
    }

    public function update(
        TourCategory $category,
        array $data
    ): TourCategory {
        $category->update($data);

        return $category->refresh();
    }

    public function delete(TourCategory $category): void
    {
        if ($category->tours()->exists()) {
            throw new DomainException(
                'Категорія містить туристичні пропозиції.'
            );
        }

        $category->delete();
    }
}
