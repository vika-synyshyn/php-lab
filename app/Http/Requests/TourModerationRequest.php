<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Tour;
use App\Models\TourModerationRecord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourModerationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', TourModerationRecord::class)
            : $user->can('update', $record);
    }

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

    private function record(): ?TourModerationRecord
    {
        $id = $this->route('recordId');

        if ($id === null) {
            return null;
        }

        $tour = Tour::findOrFail($this->route('id'));

        return $tour->moderationRecords()->findOrFail($id);
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Це поле є обов’язковим.',
            '*.string' => 'Значення повинно бути рядком.',
            '*.integer' => 'Значення повинно бути цілим числом.',
            '*.numeric' => 'Значення повинно бути числом.',
            '*.decimal' => 'Допустимо не більше двох десяткових знаків.',
            '*.exists' => 'Обраний запис не існує або недоступний.',
            '*.unique' => 'Таке значення вже існує.',
            '*.in' => 'Обрано недопустиме значення.',
            '*.date_format' => 'Некоректний формат дати або часу.',
            '*.min' => 'Значення менше за допустимий мінімум.',
            '*.max' => 'Перевищено допустиме максимальне значення.',
            '*.email' => 'Введіть коректну електронну адресу.',

        ];
    }
}
