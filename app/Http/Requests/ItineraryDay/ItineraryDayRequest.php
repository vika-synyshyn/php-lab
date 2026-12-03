<?php

declare(strict_types=1);

namespace App\Http\Requests\ItineraryDay;

use App\Http\Requests\BaseRequest;
use App\Models\ItineraryDay;
use Illuminate\Validation\Rule;

abstract class ItineraryDayRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'tour_id' => [
                'bail', 'required', 'integer', 'min:1',
                Rule::exists('tours', 'id')
                    ->where('manager_id', $this->user()->id),
            ],

            'day_number' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],

            'title' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'activities' => [
                'bail', 'required', 'string',
            ],
        ];
    }

    protected function record(): ?ItineraryDay
    {
        $record = $this->route('day');

        if ($record === null) {
            return null;
        }

        return $record instanceof ItineraryDay
            ? $record
            : ItineraryDay::findOrFail($record);
    }
}
