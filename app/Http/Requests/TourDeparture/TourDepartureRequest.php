<?php

declare(strict_types=1);

namespace App\Http\Requests\TourDeparture;

use App\Http\Requests\BaseRequest;
use App\Models\TourDeparture;
use Illuminate\Validation\Rule;

abstract class TourDepartureRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'tour_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:tours,id',
            ],

            'departure_date' => [
                'bail', 'required', 'date_format:Y-m-d',
            ],

            'capacity' => [
                'bail', 'required', 'integer',
                'min:1', 'max:4294967295',
            ],

            'available_places' => [
                'bail', 'required', 'integer',
                'min:0', 'max:4294967295',
                'lte:capacity',
            ],

            'price' => [
                'bail', 'required', 'numeric',
                'decimal:0,2', 'min:0',
                'max:99999999.99',
            ],

            'status' => [
                'bail', 'required', 'string',
                Rule::in(TourDeparture::STATUSES),
            ],
        ];
    }

    protected function record(): ?TourDeparture
    {
        $record = $this->route('departure');

        if ($record === null) {
            return null;
        }

        return $record instanceof TourDeparture
            ? $record
            : TourDeparture::findOrFail($record);
    }

    public function messages(): array
    {
        return [
            'available_places.lte' => 'Доступних місць не може бути більше за загальну кількість.',
        ] + parent::messages();
    }
}
