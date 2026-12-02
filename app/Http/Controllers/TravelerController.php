<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TravelerRequest;
use App\Models\Booking;
use App\Models\Traveler;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TravelerController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Traveler::class);

        $query = Traveler::with('booking');

        if (auth()->user()->role === 'customer') {
            $query->whereHas('booking', fn ($query) => $query->where('user_id', auth()->id()));
        }

        $travelers = $query->paginate(10);

        return view('travelers.index', compact('travelers'));
    }

    public function create(): View
    {
        $this->authorize('create', Traveler::class);

        $bookings = Booking::query()
            ->when(auth()->user()->role === 'customer',
                fn ($query) => $query->where('user_id', auth()->id()))
            ->get();

        return view('travelers.create', compact('bookings'));
    }

    public function store(TravelerRequest $request): RedirectResponse
    {
        $this->authorize('create', Traveler::class);

        $validated = $request->validated();

        Traveler::create($validated);

        return redirect()->route('travelers.index')
            ->with('success', 'Туриста успішно додано!');
    }

    public function edit(Traveler $traveler): View
    {
        $this->authorize('update', $traveler);

        $bookings = Booking::query()
            ->when(auth()->user()->role === 'customer',
                fn ($query) => $query->where('user_id', auth()->id()))
            ->get();

        return view('travelers.edit', compact('traveler', 'bookings'));
    }

    public function update(TravelerRequest $request, Traveler $traveler): RedirectResponse
    {
        $this->authorize('update', $traveler);

        $validated = $request->validated();

        $traveler->update($validated);

        return redirect()->route('travelers.index')
            ->with('success', 'Дані туриста успішно оновлено!');
    }

    public function destroy(Traveler $traveler): RedirectResponse
    {
        $this->authorize('delete', $traveler);

        $traveler->delete();

        return redirect()->route('travelers.index')
            ->with('success', 'Туриста успішно видалено!');
    }
}
