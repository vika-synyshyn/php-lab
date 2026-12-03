<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Tour;
use App\Models\User;

class TourPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Tour $tour): bool
    {
        return $tour->status === 'published'
            || in_array($user?->role, ['manager', 'admin']);
    }

    public function create(User $user): bool
    {
        return $user->role === 'manager';
    }

    public function update(User $user, Tour $tour): bool
    {
        return $user->role === 'manager'
            && $user->id === $tour->manager_id;
    }

    public function delete(User $user, Tour $tour): bool
    {
        return $this->update($user, $tour);
    }
}
