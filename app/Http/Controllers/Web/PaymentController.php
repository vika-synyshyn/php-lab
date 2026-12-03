<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Requests\Payment\UpdatePaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', Payment::class);

        return view('payments.index', ['payments' => $this->service->paginate()]);
    }

    public function create(): View
    {
        $this->authorize('create', Payment::class);

        return view('payments.create', ['bookings' => $this->service->availableBookings()]);
    }

    public function store(
        StorePaymentRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $this->service->create($data);

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно створено!');
    }

    public function edit(Payment $payment): View
    {
        $this->authorize('update', $payment);

        return view('payments.edit', ['payment' => $payment, 'bookings' => $this->service->availableBookings()]);
    }

    public function update(
        UpdatePaymentRequest $request,
        Payment $payment
    ): RedirectResponse {
        $data = $request->validated();

        $this->service->update($payment, $data);

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно оновлено!');
    }

    public function destroy(
        Payment $payment
    ): RedirectResponse {
        $this->authorize('delete', $payment);

        $this->service->delete($payment);

        return redirect()->route('payments.index')
            ->with('success', 'Платіж успішно видалено!');
    }
}
