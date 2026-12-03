<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItineraryDay\StoreItineraryDayRequest;
use App\Http\Requests\ItineraryDay\UpdateItineraryDayRequest;
use App\Models\ItineraryDay;
use App\Models\Tour;
use App\Services\ItineraryDayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItineraryDayController extends Controller
{
    public function __construct(private readonly ItineraryDayService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', ItineraryDay::class);

        return view('itinerary.index', ['days' => $this->service->paginate(auth()->user())]);
    }

    public function create(): View
    {
        $this->authorize('create', ItineraryDay::class);

        return view('itinerary.create', ['tours' => $this->service->availableTours(auth()->user())]);
    }

    public function store(
        StoreItineraryDayRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        $this->service->create($data);

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно створено!');
    }

    public function edit(ItineraryDay $day): View
    {
        $this->authorize('update', $day);

        return view('itinerary.edit', ['day' => $day, 'tours' => $this->service->availableTours(auth()->user())]);
    }

    public function update(
        UpdateItineraryDayRequest $request,
        ItineraryDay $day
    ): RedirectResponse {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        $this->service->update($day, $data);

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно оновлено!');
    }

    public function destroy(
        ItineraryDay $day
    ): RedirectResponse {
        $this->authorize('delete', $day);

        $this->service->delete($day);

        return redirect()->route('itinerary.index')
            ->with('success', 'День подорожі успішно видалено!');
    }
}
