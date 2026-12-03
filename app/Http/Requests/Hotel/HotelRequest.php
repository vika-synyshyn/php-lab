<?php

declare(strict_types=1);

namespace App\Http\Requests\Hotel;

use App\Http\Requests\BaseRequest;
use App\Models\Hotel;

abstract class HotelRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:255'],

            'stars' => [
                'bail', 'required', 'integer', 'min:1', 'max:5',
            ],

            'address' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'destination_id' => [
                'bail', 'required', 'integer',
                'min:1', 'exists:destinations,id',
            ],
        ];
    }

    protected function record(): ?Hotel
    {
        $record = $this->route('hotel');

        if ($record === null) {
            return null;
        }

        return $record instanceof Hotel
            ? $record
            : Hotel::findOrFail($record);
    }

    public function messages(): array
    {
        return [
            'stars.min' => 'Готель повинен мати від 1 до 5 зірок.',
            'stars.max' => 'Готель повинен мати від 1 до 5 зірок.',
        ] + parent::messages();
    }
}
