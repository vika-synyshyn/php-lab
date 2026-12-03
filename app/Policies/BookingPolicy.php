<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['customer', 'manager']);
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->role === 'manager'
            || ($user->role === 'customer'
                && $user->id === $booking->user_id);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->role === 'manager';
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->role === 'manager';
    }
}
