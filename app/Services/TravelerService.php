<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        return DB::transaction(function () use ($data): Traveler {
            $this->ensureAvailablePlace((int) $data['booking_id']);

            return Traveler::create($data);
        });
    }

    public function update(
        Traveler $traveler,
        array $data
    ): Traveler {
        return DB::transaction(function () use ($traveler, $data): Traveler {
            $traveler = Traveler::lockForUpdate()
                ->findOrFail($traveler->id);

            $this->ensureAvailablePlace(
                (int) $data['booking_id'],
                $traveler->id
            );

            $traveler->update($data);

            return $traveler->refresh();
        });
    }

    public function delete(Traveler $traveler): void
    {
        $traveler->delete();
    }

    private function ensureAvailablePlace(
        int $bookingId,
        ?int $travelerId = null
    ): void {
        $booking = Booking::lockForUpdate()
            ->findOrFail($bookingId);

        $count = $booking->travelers()
            ->when(
                $travelerId !== null,
                fn ($query) => $query->where('id', '!=', $travelerId)
            )
            ->count();

        if ($count >= $booking->group_size) {
            throw ValidationException::withMessages([
                'booking_id' => 'У бронюванні немає вільних місць для туриста.',
            ]);
        }
    }
}
