<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\TourData;
use App\Jobs\SendTourCreatedNotificationJob;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TourService
{
    public function paginate(
        ?User $user,
        array $filters = [],
        bool $publishedOnly = false
    ): LengthAwarePaginator {
        $query = Tour::with([
            'manager',
            'category',
            'destination',
            'hotels',
        ]);

        if ($publishedOnly || ! in_array($user?->role, ['manager', 'admin'], true)) {
            $query->where('status', 'published');
        }

        return $this->applyFilters($query, $filters)
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function formOptions(): array
    {
        return [
            'categories' => TourCategory::orderBy('name')->get(),
            'destinations' => $this->destinations(),
            'hotels' => Hotel::orderBy('name')->get(),
        ];
    }

    public function destinations(): Collection
    {
        return Destination::orderBy('country')->get();
    }

    public function create(TourData $data, User $manager): Tour
    {
        return DB::transaction(function () use ($data, $manager): Tour {
            $tour = Tour::create($data->attributes() + [
                'manager_id' => $manager->id,
                'status' => 'draft',
            ]);

            $tour->hotels()->sync($data->hotelIds ?? []);

            SendTourCreatedNotificationJob::dispatch($tour->id)
                ->afterCommit();

            return $tour->load(['category', 'destination', 'hotels']);
        });
    }

    public function update(Tour $tour, TourData $data): Tour
    {
        return DB::transaction(function () use ($tour, $data): Tour {
            if ($tour->itineraryDays()
                ->where('day_number', '>', $data->durationDays)
                ->exists()) {
                throw ValidationException::withMessages([
                    'duration_days' => 'Тривалість туру не може бути меншою за останній день його програми.',
                ]);
            }

            $tour->update($data->attributes());

            if ($data->hotelIds !== null) {
                $tour->hotels()->sync($data->hotelIds);
            }

            return $tour->load(['category', 'destination', 'hotels']);
        });
    }

    public function delete(Tour $tour): void
    {
        DB::transaction(function () use ($tour): void {
            if ($tour->departures()->whereHas('bookings')->exists()) {
                throw new DomainException(
                    'Неможливо видалити тур, оскільки він містить пов’язані бронювання.'
                );
            }

            if ($tour->moderationRecords()->exists()) {
                throw new DomainException(
                    'Неможливо видалити тур, оскільки він містить записи модерації.'
                );
            }

            $tour->delete();
        });
    }

    public function details(Tour $tour): Tour
    {
        return $tour->load([
            'manager',
            'category',
            'destination',
            'hotels',
            'itineraryDays' => fn ($query) => $query
                ->orderBy('day_number'),
            'departures' => fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('available_places', '>', 0)
                ->orderBy('departure_date'),
        ]);
    }

    private function applyFilters(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->when(
                isset($filters['destination_id']),
                fn ($query) => $query->where(
                    'destination_id',
                    $filters['destination_id']
                )
            )
            ->when(
                isset($filters['max_price']),
                fn ($query) => $query->where(
                    'base_price',
                    '<=',
                    $filters['max_price']
                )
            )
            ->when(
                isset($filters['duration_days']),
                fn ($query) => $query->where(
                    'duration_days',
                    $filters['duration_days']
                )
            );
    }
}
