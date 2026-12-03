<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TravelerService
{
    public function paginate(User $user): LengthAwarePaginator
    {
        return Traveler::with('booking')
            ->when(
                $user->role === 'customer',
                fn ($query) => $query->whereHas(
                    'booking',
                    fn ($query) => $query->where('user_id', $user->id)
                )
            )
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function availableBookings(User $user): Collection
    {
        return Booking::query()
            ->when(
                $user->role === 'customer',
                fn ($query) => $query->where('user_id', $user->id)
            )
            ->get();
    }

    public function create(array $data): Traveler
    {
        return Traveler::create($data);
    }

    public function update(
        Traveler $traveler,
        array $data
    ): Traveler {
        $traveler->update($data);

        return $traveler->refresh();
    }

    public function delete(Traveler $traveler): void
    {
        $traveler->delete();
    }
}
