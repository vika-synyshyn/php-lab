<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DictionaryPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['manager', 'admin'], true);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Model $model): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->role === 'admin';
    }
}
