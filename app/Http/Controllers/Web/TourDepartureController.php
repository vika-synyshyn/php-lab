<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourDeparture\StoreTourDepartureRequest;
use App\Http\Requests\TourDeparture\UpdateTourDepartureRequest;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Services\TourDepartureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TourDepartureController extends Controller
{
    public function __construct(private readonly TourDepartureService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', TourDeparture::class);

        return view('departures.index', ['departures' => $this->service->paginate(auth()->user())]);
    }

    public function create(): View
    {
        $this->authorize('create', TourDeparture::class);

        return view('departures.create', ['tours' => $this->service->availableTours(auth()->user())]);
    }

    public function store(
        StoreTourDepartureRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        $this->service->create($data);

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно створено!');
    }

    public function edit(TourDeparture $departure): View
    {
        $this->authorize('update', $departure);

        return view('departures.edit', ['departure' => $departure, 'tours' => $this->service->availableTours(auth()->user())]);
    }

    public function update(
        UpdateTourDepartureRequest $request,
        TourDeparture $departure
    ): RedirectResponse {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        $this->service->update($departure, $data);

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно оновлено!');
    }

    public function destroy(
        TourDeparture $departure
    ): RedirectResponse {
        $this->authorize('delete', $departure);

        try {
            $this->service->delete($departure);
        } catch (\DomainException $exception) {
            return redirect()->route('departures.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('departures.index')
            ->with('success', 'Виїзд успішно видалено!');
    }
}
