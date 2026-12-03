<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Destination;
use App\Models\Hotel;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class HotelService
{
    public function paginate(): LengthAwarePaginator
    {
        return Hotel::with('destination')
            ->withCount('tours')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function destinations(): Collection
    {
        return Destination::all();
    }

    public function create(array $data): Hotel
    {
        return Hotel::create($data)->load('destination');
    }

    public function update(Hotel $hotel, array $data): Hotel
    {
        $hotel->update($data);

        return $hotel->refresh()->load('destination');
    }

    public function delete(Hotel $hotel): void
    {
        if ($hotel->tours()->exists()) {
            throw new DomainException(
                'Готель пов’язаний із туристичними пропозиціями.'
            );
        }

        $hotel->delete();
    }
}
