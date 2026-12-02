<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TourDepartureRequest;
use App\Models\Tour;
use App\Models\TourDeparture;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TourDepartureController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', TourDeparture::class);

        $departures = TourDeparture::with('tour')
            ->whereHas('tour', function ($query) {
                $query->where('manager_id', auth()->id());
            })
            ->withCount('bookings')
            ->paginate(10);

        return view('departures.index', compact('departures'));
    }

    public function create(): View
    {
        $this->authorize('create', TourDeparture::class);

        $tours = Tour::where(
            'manager_id',
            auth()->id()
        )->get();

        return view('departures.create', compact('tours'));
    }

    public function store(
        TourDepartureRequest $request
    ): RedirectResponse {
        $this->authorize('create', TourDeparture::class);

        $validated = $request->validated();

        $tour = Tour::findOrFail($validated['tour_id']);

        $this->authorize('update', $tour);

        TourDeparture::create($validated);

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно створено!');
    }

    public function edit(TourDeparture $departure): View
    {
        $this->authorize('update', $departure);

        $tours = Tour::where(
            'manager_id',
            auth()->id()
        )->get();

        return view('departures.edit', compact(
            'departure',
            'tours'
        ));
    }

    public function update(
        TourDepartureRequest $request,
        TourDeparture $departure
    ): RedirectResponse {
        $this->authorize('update', $departure);

        $validated = $request->validated();

        $tour = Tour::findOrFail($validated['tour_id']);

        $this->authorize('update', $tour);

        $departure->update($validated);

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно оновлено!');
    }

    public function destroy(
        TourDeparture $departure
    ): RedirectResponse {
        $this->authorize('delete', $departure);

        if ($departure->bookings()->exists()) {
            return redirect()->route('departures.index')
                ->with(
                    'error',
                    'Виїзд містить пов’язані бронювання.'
                );
        }

        $departure->delete();

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно видалено!');
    }
}
