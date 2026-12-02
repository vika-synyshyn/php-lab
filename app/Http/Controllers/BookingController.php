<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\TourDeparture;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        $query = Booking::with(['customer', 'departure']);

        if ($request->user()->role === 'customer') {
            $query->where('user_id', $request->user()->id);
        }

        $bookings = $query->orderBy('id', 'desc')->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function show(Request $request, string $id): View
    {
        $this->authorize('viewAny', Booking::class);

        $booking = Booking::with([
            'customer',
            'departure',
            'travelers',
            'payments',
        ])->findOrFail($id);

        $this->authorize('view', $booking);

        return view('bookings.show', compact('booking'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Booking::class);

        $users = User::where('role', 'customer')->get();

        $departures = TourDeparture::whereHas('tour', function ($query) {
            $query->where('status', 'published');
        })->get();

        return view('bookings.create', compact('users', 'departures'));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $this->authorize('create', Booking::class);

        if ($request->user()->role === 'customer') {
            $request->merge([
                'user_id' => $request->user()->id,
            ]);
        }

        $validated = $request->validated();

        $departure = TourDeparture::whereHas('tour', function ($query) {
            $query->where('status', 'published');
        })->findOrFail($validated['tour_departure_id']);

        $validated['total_amount'] = $this->totalAmount($departure, (int) $validated['group_size']);

        $validated['status'] = 'pending';

        Booking::create($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно створено!');
    }

    public function edit(Request $request, string $id): View
    {
        $booking = Booking::findOrFail($id);

        $this->authorize('update', $booking);

        $users = User::where('role', 'customer')->get();

        $departures = TourDeparture::whereHas('tour', function ($query) {
            $query->where('status', 'published');
        })->get();

        return view('bookings.edit', compact(
            'booking',
            'users',
            'departures'
        ));
    }

    public function update(BookingRequest $request, string $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $this->authorize('update', $booking);

        $validated = $request->validated();

        $departure = TourDeparture::whereHas('tour', function ($query) {
            $query->where('status', 'published');
        })->findOrFail($validated['tour_departure_id']);

        $validated['total_amount'] = $this->totalAmount($departure, (int) $validated['group_size']);

        $booking->update($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно оновлено!');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $this->authorize('delete', $booking);

        if ($booking->payments()->exists() || $booking->travelers()->exists()) {
            return redirect()->route('bookings.index')
                ->with('error', 'Бронювання має пов’язані платежі або туристів.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно видалено!');
    }

    private function totalAmount(
        TourDeparture $departure,
        int $groupSize
    ): string {
        $priceInCents = (int) str_replace(
            '.', '', (string) $departure->price
        );

        if ($priceInCents > intdiv(9999999999, $groupSize)) {
            throw ValidationException::withMessages([
                'group_size' => 'Перевищено максимальну суму бронювання.',
            ]);
        }

        $total = $priceInCents * $groupSize;

        return sprintf(
            '%d.%02d',
            intdiv($total, 100),
            $total % 100
        );
    }
}
