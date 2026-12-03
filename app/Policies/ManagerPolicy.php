<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ItineraryDay;
use App\Models\TourDeparture;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ManagerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'manager';
    }

    public function view(User $user, Model $model): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Model $model): bool
    {
        if ($user->role !== 'manager') {
            return false;
        }

        if ($model instanceof TourDeparture || $model instanceof ItineraryDay) {
            return $model->tour->manager_id === $user->id;
        }

        return true;
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->update($user, $model);
    }
}
