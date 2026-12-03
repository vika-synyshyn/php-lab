<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\TourDeparture;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function paginate(User $user): LengthAwarePaginator
    {
        return Booking::with(['customer', 'departure'])
            ->when(
                $user->role === 'customer',
                fn ($query) => $query->where('user_id', $user->id)
            )
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function formOptions(): array
    {
        return [
            'users' => User::where('role', 'customer')->get(),
            'departures' => TourDeparture::whereHas(
                'tour',
                fn ($query) => $query->where('status', 'published')
            )->get(),
        ];
    }

    public function create(array $data, User $user): Booking
    {
        return DB::transaction(function () use ($data, $user): Booking {
            if ($user->role === 'customer') {
                $data['user_id'] = $user->id;
            }

            $departure = TourDeparture::with('tour')
                ->lockForUpdate()
                ->findOrFail($data['tour_departure_id']);

            $size = (int) $data['group_size'];

            $this->validateDeparture($departure, $size, true);

            $data['total_amount'] = $this->calculateTotal(
                $departure->price,
                $size
            );

            $data['status'] = 'pending';

            $this->reservePlaces($departure, $size);

            return Booking::create($data)->load('departure');
        });
    }

    public function update(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data): Booking {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            $departures = TourDeparture::with('tour')
                ->whereIn('id', [
                    $booking->tour_departure_id,
                    $data['tour_departure_id'],
                ])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldDeparture = $departures->get($booking->tour_departure_id);
            $newDeparture = $departures->get($data['tour_departure_id']);

            if (! $newDeparture || ! $oldDeparture) {
                throw ValidationException::withMessages([
                    'tour_departure_id' => 'Туристичний виїзд не існує.',
                ]);
            }

            $size = (int) $data['group_size'];
            $sameDeparture = $oldDeparture->id === $newDeparture->id;

            $this->validateDeparture(
                $newDeparture,
                $size,
                ! $sameDeparture
            );

            $data['total_amount'] = $this->calculateTotal(
                $newDeparture->price,
                $size
            );

            if ($booking->status !== 'cancelled') {
                if ($sameDeparture) {
                    $difference = $size - $booking->group_size;

                    if ($difference > 0) {
                        $this->reservePlaces($newDeparture, $difference);
                    } elseif ($difference < 0) {
                        $this->releasePlaces($oldDeparture, -$difference);
                    }
                } else {
                    $this->reservePlaces($newDeparture, $size);
                    $this->releasePlaces(
                        $oldDeparture,
                        $booking->group_size
                    );
                }
            }

            $booking->update($data);

            return $booking->refresh()->load('departure');
        });
    }

    public function delete(Booking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($booking->payments()->exists()
                || $booking->travelers()->exists()) {
                throw new DomainException(
                    'Бронювання містить пов’язані платежі або туристів.'
                );
            }

            if ($booking->status !== 'cancelled') {
                $departure = TourDeparture::lockForUpdate()
                    ->findOrFail($booking->tour_departure_id);

                $this->releasePlaces($departure, $booking->group_size);
            }

            $booking->delete();
        });
    }

    public function calculateTotal(string $price, int $size): string
    {
        if ($size < 1) {
            throw ValidationException::withMessages([
                'group_size' => 'Кількість туристів повинна бути додатною.',
            ]);
        }

        $priceInCents = (int) str_replace('.', '', $price);

        if ($priceInCents > intdiv(9999999999, $size)) {
            throw ValidationException::withMessages([
                'group_size' => 'Перевищено максимальну суму бронювання.',
            ]);
        }

        $total = $priceInCents * $size;

        return sprintf(
            '%d.%02d',
            intdiv($total, 100),
            $total % 100
        );
    }

    private function validateDeparture(
        TourDeparture $departure,
        int $size,
        bool $requireScheduled
    ): void {
        if ($departure->tour?->status !== 'published'
            || ($requireScheduled && $departure->status !== 'scheduled')) {
            throw ValidationException::withMessages([
                'tour_departure_id' => 'Обраний туристичний виїзд недоступний.',
            ]);
        }

        if ($size < 1 || $size > $departure->capacity) {
            throw ValidationException::withMessages([
                'group_size' => 'Недопустима кількість туристів.',
            ]);
        }
    }

    private function reservePlaces(
        TourDeparture $departure,
        int $size
    ): void {
        $updated = TourDeparture::whereKey($departure->id)
            ->where('available_places', '>=', $size)
            ->decrement('available_places', $size);

        if ($updated === 0) {
            throw ValidationException::withMessages([
                'group_size' => 'Недостатньо доступних місць.',
            ]);
        }
    }

    public function details(Booking $booking): Booking
    {
        return $booking->load([
            'customer',
            'departure',
            'travelers',
            'payments',
        ]);
    }

    private function releasePlaces(
        TourDeparture $departure,
        int $size
    ): void {
        $updated = TourDeparture::whereKey($departure->id)
            ->whereRaw('available_places + ? <= capacity', [$size])
            ->increment('available_places', $size);

        if ($updated === 0) {
            throw new DomainException(
                'Порушено баланс доступних місць виїзду.'
            );
        }
    }
}
