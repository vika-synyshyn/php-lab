<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TourRequest;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Tour::class);

        $query = Tour::with(['manager', 'category', 'destination', 'hotels']);

        if (! in_array($request->user()?->role, ['manager', 'admin'])) {
            $query->where('status', 'published');
        }

        $tours = $query->orderBy('id', 'desc')->paginate(10);

        return view('tours.index', compact('tours'));
    }

    public function show(Request $request, string $id): View
    {
        $query = Tour::with([
            'manager',
            'category',
            'destination',
            'hotels',
            'itineraryDays' => fn ($query) => $query->orderBy('day_number'),
            'departures' => fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('available_places', '>', 0)
                ->orderBy('departure_date'),
        ]);

        if (! in_array($request->user()?->role, ['manager', 'admin'])) {
            $query->where('status', 'published');
        }

        $tour = $query->findOrFail($id);

        $this->authorize('view', $tour);

        return view('tours.show', compact('tour'));
    }

    public function create(): View
    {
        $this->authorize('create', Tour::class);

        $categories = TourCategory::orderBy('name')->get();
        $destinations = Destination::orderBy('country')->get();
        $hotels = Hotel::orderBy('name')->get();

        return view('tours.create', compact(
            'categories',
            'destinations',
            'hotels'
        ));
    }

    public function store(TourRequest $request): RedirectResponse
    {
        $this->authorize('create', Tour::class);

        $validated = $request->validated();

        $hotelIds = $validated['hotel_ids'] ?? [];
        unset($validated['hotel_ids']);

        $validated['manager_id'] = $request->user()->id;
        $validated['status'] = 'draft';

        DB::transaction(function () use ($validated, $hotelIds) {
            $tour = Tour::create($validated);
            $tour->hotels()->sync($hotelIds);
        });

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно створено!');
    }

    public function edit(string $id): View
    {
        $tour = Tour::with('hotels')->findOrFail($id);

        $this->authorize('update', $tour);

        $categories = TourCategory::orderBy('name')->get();
        $destinations = Destination::orderBy('country')->get();
        $hotels = Hotel::orderBy('name')->get();

        return view('tours.edit', compact(
            'tour',
            'categories',
            'destinations',
            'hotels'
        ));
    }

    public function update(TourRequest $request, string $id): RedirectResponse
    {
        $tour = Tour::findOrFail($id);

        $this->authorize('update', $tour);

        $validated = $request->validated();

        $hotelIds = $validated['hotel_ids'] ?? [];
        unset($validated['hotel_ids']);

        DB::transaction(function () use ($tour, $validated, $hotelIds) {
            $tour->update($validated);
            $tour->hotels()->sync($hotelIds);
        });

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно оновлено!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $tour = Tour::findOrFail($id);
        $this->authorize('delete', $tour);

        if ($tour->departures()->whereHas('bookings')->exists()) {
            return redirect()->route('tours.index')
                ->with('error', 'Неможливо видалити тур, оскільки він містить пов’язані бронювання.');
        }

        $tour->delete();

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно видалено!');
    }
}
