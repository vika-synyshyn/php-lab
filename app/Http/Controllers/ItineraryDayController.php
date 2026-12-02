<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ItineraryDayRequest;
use App\Models\ItineraryDay;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItineraryDayController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', ItineraryDay::class);

        $days = ItineraryDay::with('tour')
            ->whereHas('tour', function ($query) {
                $query->where('manager_id', auth()->id());
            })
            ->orderBy('tour_id')
            ->orderBy('day_number')
            ->paginate(10);

        return view('itinerary.index', compact('days'));
    }

    public function create(): View
    {
        $this->authorize('create', ItineraryDay::class);

        $tours = Tour::where('manager_id', auth()->id())->get();

        return view('itinerary.create', compact('tours'));
    }

    public function store(
        ItineraryDayRequest $request
    ): RedirectResponse {
        $this->authorize('create', ItineraryDay::class);

        $validated = $request->validated();

        $tour = Tour::findOrFail($validated['tour_id']);

        $this->authorize('update', $tour);

        ItineraryDay::create($validated);

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно створено!');
    }

    public function edit(ItineraryDay $day): View
    {
        $this->authorize('update', $day);

        $tours = Tour::where('manager_id', auth()->id())->get();

        return view('itinerary.edit', compact('day', 'tours'));
    }

    public function update(
        ItineraryDayRequest $request,
        ItineraryDay $day
    ): RedirectResponse {
        $this->authorize('update', $day);

        $validated = $request->validated();

        $tour = Tour::findOrFail($validated['tour_id']);

        $this->authorize('update', $tour);

        $day->update($validated);

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно оновлено!');
    }

    public function destroy(
        ItineraryDay $day
    ): RedirectResponse {
        $this->authorize('delete', $day);

        $day->delete();

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно видалено!');
    }
}
