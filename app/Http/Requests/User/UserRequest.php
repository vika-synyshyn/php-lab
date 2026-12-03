<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\Http\Requests\BaseRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

abstract class UserRequest extends BaseRequest
{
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

    protected function record(): ?User
    {
        $record = $this->route('user');

        if ($record === null) {
            return null;
        }

        return $record instanceof User
            ? $record
            : User::findOrFail($record);
    }
}
