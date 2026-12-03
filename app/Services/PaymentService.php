<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PaymentService
{
    public function paginate(): LengthAwarePaginator
    {
        return Payment::with('booking')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function availableBookings(): Collection
    {
        return Booking::all();
    }

    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function update(Payment $payment, array $data): Payment
    {
        $payment->update($data);

        return $payment->refresh();
    }

    public function delete(Payment $payment): void
    {
        $payment->delete();
    }
}
