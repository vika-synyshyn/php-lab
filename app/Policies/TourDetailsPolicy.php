<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TourDeparture;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class TourDetailsPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['customer', 'manager', 'admin'], true);
    }

    public function view(User $user, Model $model): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'manager') {
            return $model->tour?->manager_id === $user->id;
        }

        if ($user->role !== 'customer'
            || $model->tour?->status !== 'published') {
            return false;
        }

        return ! ($model instanceof TourDeparture)
            || $model->status === 'scheduled';
    }

    public function create(User $user): bool
    {
        return $user->role === 'manager';
    }

    public function update(User $user, Model $model): bool
    {
        return $user->role === 'manager'
            && $model->tour?->manager_id === $user->id;
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->update($user, $model);
    }
}
