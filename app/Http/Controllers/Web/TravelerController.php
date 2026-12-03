<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Traveler\StoreTravelerRequest;
use App\Http\Requests\Traveler\UpdateTravelerRequest;
use App\Models\Traveler;
use App\Services\TravelerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TravelerController extends Controller
{
    public function __construct(private readonly TravelerService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', Traveler::class);

        return view('travelers.index', ['travelers' => $this->service->paginate(auth()->user())]);
    }

    public function create(): View
    {
        $this->authorize('create', Traveler::class);

        return view('travelers.create', ['bookings' => $this->service->availableBookings(auth()->user())]);
    }

    public function store(StoreTravelerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->service->create($data);

        return redirect()->route('travelers.index')
            ->with('success', 'Туриста успішно додано!');
    }

    public function edit(Traveler $traveler): View
    {
        $this->authorize('update', $traveler);

        return view('travelers.edit', ['traveler' => $traveler, 'bookings' => $this->service->availableBookings(auth()->user())]);
    }

    public function update(UpdateTravelerRequest $request, Traveler $traveler): RedirectResponse
    {
        $data = $request->validated();

        $this->service->update($traveler, $data);

        return redirect()->route('travelers.index')
            ->with('success', 'Дані туриста успішно оновлено!');
    }

    public function destroy(Traveler $traveler): RedirectResponse
    {
        $this->authorize('delete', $traveler);

        $this->service->delete($traveler);

        return redirect()->route('travelers.index')
            ->with('success', 'Туриста успішно видалено!');
    }
}
