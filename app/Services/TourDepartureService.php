<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tour;
use App\Models\TourDeparture;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TourDepartureService
{
    public function paginate(User $user): LengthAwarePaginator
    {
        return TourDeparture::with('tour')
            ->withCount('bookings')
            ->whereHas('tour', function ($query) use ($user) {
                if ($user->role === 'manager') {
                    $query->where('manager_id', $user->id);
                } elseif ($user->role === 'customer') {
                    $query->where('status', 'published');
                }
            })
            ->when(
                $user->role === 'customer',
                fn ($query) => $query->where('status', 'scheduled')
            )
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function availableTours(User $user): Collection
    {
        return Tour::where('manager_id', $user->id)->get();
    }

    public function create(array $data): TourDeparture
    {
        return TourDeparture::create($data);
    }

    public function update(
        TourDeparture $departure,
        array $data
    ): TourDeparture {
        return DB::transaction(function () use ($departure, $data): TourDeparture {
            $departure = TourDeparture::lockForUpdate()
                ->findOrFail($departure->id);

            $reserved = (int) $departure->bookings()
                ->where('status', '!=', 'cancelled')
                ->sum('group_size');

            if ($data['capacity'] < $reserved
                || $data['available_places'] > $data['capacity'] - $reserved) {
                throw ValidationException::withMessages([
                    'available_places' => 'Врахуйте вже заброньовані місця.',
                ]);
            }

            $departure->update($data);

            return $departure->refresh();
        });
    }

    public function delete(TourDeparture $departure): void
    {
        if ($departure->bookings()->exists()) {
            throw new DomainException(
                'Виїзд містить пов’язані бронювання.'
            );
        }

        $departure->delete();
    }
}
