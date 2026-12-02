<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\HotelRequest;
use App\Models\Destination;
use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Hotel::class);

        $hotels = Hotel::with('destination')
            ->withCount('tours')
            ->paginate(10);

        return view('hotels.index', compact('hotels'));
    }

    public function create(): View
    {
        $this->authorize('create', Hotel::class);

        $destinations = Destination::all();

        return view('hotels.create', compact('destinations'));
    }

    public function store(HotelRequest $request): RedirectResponse
    {
        $this->authorize('create', Hotel::class);

        $validated = $request->validated();

        Hotel::create($validated);

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно створено!');
    }

    public function edit(Hotel $hotel): View
    {
        $this->authorize('update', $hotel);

        $destinations = Destination::all();

        return view('hotels.edit', compact('hotel', 'destinations'));
    }

    public function update(HotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $this->authorize('update', $hotel);

        $validated = $request->validated();

        $hotel->update($validated);

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно оновлено!');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $this->authorize('delete', $hotel);

        if ($hotel->tours()->exists()) {
            return redirect()->route('hotels.index')
                ->with('error', 'Готель пов’язаний із туристичними пропозиціями.');
        }

        $hotel->delete();

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно видалено!');
    }
}
