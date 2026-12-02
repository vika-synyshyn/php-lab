<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Payment::class);

        $payments = Payment::with('booking')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $this->authorize('create', Payment::class);

        $bookings = Booking::all();

        return view('payments.create', compact('bookings'));
    }

    public function store(
        PaymentRequest $request
    ): RedirectResponse {
        $this->authorize('create', Payment::class);

        $validated = $request->validated();

        Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно створено!');
    }

    public function edit(Payment $payment): View
    {
        $this->authorize('update', $payment);

        $bookings = Booking::all();

        return view('payments.edit', compact(
            'payment',
            'bookings'
        ));
    }

    public function update(
        PaymentRequest $request,
        Payment $payment
    ): RedirectResponse {
        $this->authorize('update', $payment);

        $validated = $request->validated();

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно оновлено!');
    }

    public function destroy(
        Payment $payment
    ): RedirectResponse {
        $this->authorize('delete', $payment);

        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно видалено!');
    }
}
