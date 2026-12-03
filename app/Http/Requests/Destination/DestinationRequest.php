<?php

declare(strict_types=1);

namespace App\Http\Requests\Destination;

use App\Http\Requests\BaseRequest;
use App\Models\Destination;

abstract class DestinationRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'country' => ['bail', 'required', 'string', 'max:255'],
            'region' => ['bail', 'required', 'string', 'max:255'],
            'city' => ['bail', 'required', 'string', 'max:255'],
        ];
    }

    protected function record(): ?Destination
    {
        $record = $this->route('destination');

        if ($record === null) {
            return null;
        }

        return $record instanceof Destination
            ? $record
            : Destination::findOrFail($record);
    }
}
