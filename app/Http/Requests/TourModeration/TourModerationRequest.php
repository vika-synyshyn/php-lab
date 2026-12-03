<?php

declare(strict_types=1);

namespace App\Http\Requests\TourModeration;

use App\Http\Requests\BaseRequest;
use App\Models\TourModerationRecord;
use Illuminate\Validation\Rule;

abstract class TourModerationRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'decision' => [
                'bail', 'required', 'string',
                Rule::in(TourModerationRecord::DECISIONS),
            ],

            'reason' => [
                'nullable', 'string',
            ],
        ];
    }

    protected function record(): ?TourModerationRecord
    {
        return $this->route('moderationRecord');
    }
}
