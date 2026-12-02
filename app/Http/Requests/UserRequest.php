<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $record = $this->record();

        return $record === null
            ? $user->can('create', User::class)
            : $user->can('update', $record);
    }

    public function rules(): array
    {
        return [
            'full_name' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'email' => [
                'bail', 'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')
                    ->ignore($this->record()?->id),
            ],

            'password' => [
                'bail',
                $this->isMethod('POST') ? 'required' : 'nullable',
                'string', 'min:8', 'max:72',

                function ($attribute, $value, $fail): void {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Пароль не може перевищувати 72 байти.');
                    }
                },
            ],

            'role' => [
                'bail', 'required', 'string',
                Rule::in(User::ROLES),
            ],
        ];
    }

    private function record(): ?User
    {
        $record = $this->route('user');

        if ($record === null) {
            return null;
        }

        return $record instanceof User
            ? $record
            : User::findOrFail($record);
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
