<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Destination;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DestinationService
{
    public function paginate(): LengthAwarePaginator
    {
        return Destination::withCount(['tours', 'hotels'])
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function create(array $data): Destination
    {
        return Destination::create($data);
    }

    public function update(
        Destination $destination,
        array $data
    ): Destination {
        $destination->update($data);

        return $destination->refresh();
    }

    public function delete(Destination $destination): void
    {
        if ($destination->tours()->exists()
            || $destination->hotels()->exists()) {
            throw new DomainException(
                'Напрямок містить пов’язані тури або готелі.'
            );
        }

        $destination->delete();
    }
}
