<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ItineraryDay;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ItineraryDayService
{
    public function paginate(User $user): LengthAwarePaginator
    {
        return ItineraryDay::with('tour')
            ->whereHas('tour', function ($query) use ($user) {
                if ($user->role === 'manager') {
                    $query->where('manager_id', $user->id);
                } elseif ($user->role === 'customer') {
                    $query->where('status', 'published');
                }
            })
            ->orderBy('tour_id')
            ->orderBy('day_number')
            ->paginate(10);
    }

    public function availableTours(User $user): Collection
    {
        return Tour::where('manager_id', $user->id)->get();
    }

    public function create(array $data): ItineraryDay
    {
        $this->validateDay($data);

        return ItineraryDay::create($data);
    }

    public function update(
        ItineraryDay $day,
        array $data
    ): ItineraryDay {
        $this->validateDay($data, $day);

        $day->update($data);

        return $day->refresh();
    }

    public function delete(ItineraryDay $day): void
    {
        $day->delete();
    }

    private function validateDay(
        array $data,
        ?ItineraryDay $day = null
    ): void {
        $tour = Tour::findOrFail($data['tour_id']);

        if ($data['day_number'] > $tour->duration_days) {
            throw ValidationException::withMessages([
                'day_number' => 'Номер дня перевищує тривалість туру.',
            ]);
        }

        $exists = ItineraryDay::where('tour_id', $tour->id)
            ->where('day_number', $data['day_number'])
            ->when(
                $day !== null,
                fn ($query) => $query->where('id', '!=', $day->id)
            )
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'day_number' => 'Такий день уже існує у програмі туру.',
            ]);
        }
    }
}
