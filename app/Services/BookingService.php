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
use InvalidArgumentException;
use OverflowException;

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

    public function details(Booking $booking): Booking
    {
        return $booking->load([
            'customer',
            'departure',
            'travelers',
            'payments',
        ]);
    }

    public function formOptions(?Booking $booking = null): array
    {
        return [
            'users' => User::where('role', 'customer')->get(),

            'departures' => TourDeparture::where(function ($query) use ($booking) {
                $query->where(function ($query) {
                    $query->where('status', 'scheduled')
                        ->where('available_places', '>', 0)
                        ->whereHas(
                            'tour',
                            fn ($query) => $query->where('status', 'published')
                        );
                });

                if ($booking !== null) {
                    $query->orWhere('id', $booking->tour_departure_id);
                }
            })->get(),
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

            $data['total_amount'] = $this->bookingTotal(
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
            $booking = Booking::lockForUpdate()
                ->findOrFail($booking->id);

            $status = $data['status'] ?? $booking->status;

            if ($status !== $booking->status
                || in_array($booking->status, ['cancelled', 'completed'], true)) {
                return $this->changeStatus($booking, $data, $status);
            }

            $departures = TourDeparture::with('tour')
                ->whereIn('id', [
                    $booking->tour_departure_id,
                    $data['tour_departure_id'],
                ])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldDeparture = $departures->get(
                $booking->tour_departure_id
            );

            $newDeparture = $departures->get(
                $data['tour_departure_id']
            );

            if (! $newDeparture || ! $oldDeparture) {
                throw ValidationException::withMessages([
                    'tour_departure_id' => 'Туристичний виїзд не існує.',
                ]);
            }

            $size = (int) $data['group_size'];

            $sameDeparture = $oldDeparture->id === $newDeparture->id;

            $this->ensureGroupSize($booking, $size);

            $this->validateDeparture(
                $newDeparture,
                $size,
                ! $sameDeparture
            );

            $data['total_amount'] = $this->bookingTotal(
                $newDeparture->price,
                $size
            );

            $this->redistributePlaces(
                $booking,
                $oldDeparture,
                $newDeparture,
                $size
            );

            $booking->update($data);

            return $booking->refresh()->load('departure');
        });
    }

    public function delete(Booking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking = Booking::lockForUpdate()
                ->findOrFail($booking->id);

            if ($booking->status === 'completed') {
                throw new DomainException(
                    'Завершене бронювання не можна видалити.'
                );
            }

            if ($booking->payments()->exists()
                || $booking->travelers()->exists()) {
                throw new DomainException(
                    'Бронювання містить пов’язані платежі або туристів.'
                );
            }

            if ($booking->status !== 'cancelled') {
                $departure = TourDeparture::lockForUpdate()
                    ->findOrFail($booking->tour_departure_id);

                $this->releasePlaces(
                    $departure,
                    $booking->group_size
                );
            }

            $booking->delete();
        });
    }

    public function calculateTotal(string $price, int $size): string
    {
        if ($size < 1) {
            throw new InvalidArgumentException(
                'Кількість туристів повинна бути додатною.'
            );
        }

        if (! preg_match('/\A([0-9]+)(?:\.([0-9]{1,2}))?\z/', $price, $parts)) {
            throw new InvalidArgumentException(
                'Некоректна ціна виїзду.'
            );
        }

        $whole = ltrim($parts[1], '0');

        if (strlen($whole) > 8) {
            throw new OverflowException(
                'Перевищено максимальну суму бронювання.'
            );
        }

        $priceInCents = (int) $whole * 100
            + (int) str_pad($parts[2] ?? '', 2, '0');

        if ($priceInCents > intdiv(9999999999, $size)) {
            throw new OverflowException(
                'Перевищено максимальну суму бронювання.'
            );
        }

        $total = $priceInCents * $size;

        return sprintf(
            '%d.%02d',
            intdiv($total, 100),
            $total % 100
        );
    }

    private function bookingTotal(string $price, int $size): string
    {
        try {
            return $this->calculateTotal($price, $size);
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'tour_departure_id' => $exception->getMessage(),
            ]);
        } catch (OverflowException $exception) {
            throw ValidationException::withMessages([
                'group_size' => $exception->getMessage(),
            ]);
        }
    }

    private function ensureGroupSize(Booking $booking, int $size): void
    {
        if ($booking->travelers()->count() > $size) {
            throw ValidationException::withMessages([
                'group_size' => 'Кількість місць не може бути меншою за кількість зареєстрованих туристів.',
            ]);
        }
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

    private function changeStatus(
        Booking $booking,
        array $data,
        string $status
    ): Booking {
        if (! in_array($status, $booking->allowedStatuses(), true)) {
            throw ValidationException::withMessages([
                'status' => 'Недопустимий перехід між статусами бронювання.',
            ]);
        }

        $this->ensureUnchangedBooking($booking, $data);

        if ($status === $booking->status) {
            return $booking->load('departure');
        }

        if ($status === 'cancelled') {
            $departure = TourDeparture::lockForUpdate()
                ->findOrFail($booking->tour_departure_id);

            try {
                $this->releasePlaces(
                    $departure,
                    $booking->group_size
                );
            } catch (DomainException $exception) {
                throw ValidationException::withMessages([
                    'status' => $exception->getMessage(),
                ]);
            }
        }

        $booking->update(['status' => $status]);

        return $booking->refresh()->load('departure');
    }

    private function ensureUnchangedBooking(
        Booking $booking,
        array $data
    ): void {
        foreach ([
            'user_id',
            'tour_departure_id',
            'booking_code',
            'group_size',
        ] as $field) {
            if (array_key_exists($field, $data)
                && (string) $data[$field] !== (string) $booking->{$field}) {
                throw ValidationException::withMessages([
                    'status' => 'Змінюйте статус окремо від інших даних бронювання.',
                ]);
            }
        }
    }

    private function redistributePlaces(
        Booking $booking,
        TourDeparture $oldDeparture,
        TourDeparture $newDeparture,
        int $size
    ): void {
        if ($oldDeparture->id !== $newDeparture->id) {
            $this->reservePlaces($newDeparture, $size);

            $this->releasePlaces(
                $oldDeparture,
                $booking->group_size
            );

            return;
        }

        $difference = $size - $booking->group_size;

        if ($difference > 0) {
            $this->reservePlaces($newDeparture, $difference);
        } elseif ($difference < 0) {
            $this->releasePlaces($oldDeparture, -$difference);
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
