<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => [
                'bail', 'required', 'string', 'max:255',
            ],

            'email' => [
                'bail', 'required', 'string',
                'email', 'max:255', 'unique:users,email',
            ],

            'password' => [
                'bail', 'required', 'string',
                'min:8', 'max:72', 'confirmed',

                function ($attribute, $value, $fail): void {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Пароль не може перевищувати 72 байти.');
                    }
                },
            ],
        ];
    }
}
