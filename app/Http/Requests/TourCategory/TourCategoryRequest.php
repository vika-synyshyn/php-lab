<?php

declare(strict_types=1);

namespace App\Http\Requests\TourCategory;

use App\Http\Requests\BaseRequest;
use App\Models\TourCategory;
use Illuminate\Validation\Rule;

abstract class TourCategoryRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'bail', 'required', 'string', 'max:255',
                Rule::unique('tour_categories', 'name')
                    ->ignore($this->record()?->id),
            ],
        ];
    }

    protected function record(): ?TourCategory
    {
        $record = $this->route('category');

        if ($record === null) {
            return null;
        }

        return $record instanceof TourCategory
            ? $record
            : TourCategory::findOrFail($record);
    }
}
