<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function paginate(): LengthAwarePaginator
    {
        return User::orderByDesc('id')->paginate(10);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(
        User $user,
        array $data,
        User $actor
    ): User {
        if ($actor->id === $user->id
            && $data['role'] !== 'admin') {
            throw ValidationException::withMessages([
                'role' => 'Не можна змінити власну роль адміністратора.',
            ]);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return $user->refresh();
    }

    public function delete(User $user, User $actor): void
    {
        if ($actor->id === $user->id) {
            throw ValidationException::withMessages([
                'user' => 'Не можна видалити власний обліковий запис.',
            ]);
        }

        DB::transaction(function () use ($user): void {
            if ($user->tours()->exists()
                || $user->bookings()->exists()
                || $user->moderationRecords()->exists()) {
                throw new DomainException(
                    'Користувач має пов’язані записи.'
                );
            }

            $user->tokens()->delete();

            $user->delete();
        });
    }
}
