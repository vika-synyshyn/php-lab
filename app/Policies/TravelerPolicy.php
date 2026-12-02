<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Traveler;
use App\Models\User;

class TravelerPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['customer', 'manager'], true);
    }

    public function view(User $user, Traveler $traveler): bool
    {
        return $user->role === 'manager'
            || ($user->role === 'customer'
                && $traveler->booking?->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Traveler $traveler): bool
    {
        return $this->view($user, $traveler);
    }

    public function delete(User $user, Traveler $traveler): bool
    {
        return $this->view($user, $traveler);
    }
}
