<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        return view('bookings.index', [
            'bookings' => $this->service->paginate($request->user()),
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('bookings.show', [
            'booking' => $this->service->details($booking),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Booking::class);

        return view('bookings.create', $this->service->formOptions());
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request->user());

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно створено!');
    }

    public function edit(Request $request, Booking $booking): View
    {

        $this->authorize('update', $booking);

        return view('bookings.edit', ['booking' => $booking] + $this->service->formOptions());
    }

    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {

        $this->service->update($booking, $request->validated());

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно оновлено!');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {

        $this->authorize('delete', $booking);

        try {
            $this->service->delete($booking);
        } catch (\DomainException $exception) {
            return redirect()->route('bookings.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно видалено!');
    }
}
