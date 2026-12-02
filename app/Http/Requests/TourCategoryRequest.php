<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\TourCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', TourCategory::class)
            : $user->can('update', $record);
    }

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

    private function record(): ?TourCategory
    {
        $record = $this->route('category');

        if ($record === null) {
            return null;
        }

        return $record instanceof TourCategory
            ? $record
            : TourCategory::findOrFail($record);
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
