<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\StoreHotelRequest;
use App\Http\Requests\Hotel\UpdateHotelRequest;
use App\Models\Hotel;
use App\Services\HotelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function __construct(private readonly HotelService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', Hotel::class);

        return view('hotels.index', ['hotels' => $this->service->paginate()]);
    }

    public function create(): View
    {
        $this->authorize('create', Hotel::class);

        $destinations = $this->service->destinations();

        return view('hotels.create', compact('destinations'));
    }

    public function store(StoreHotelRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно створено!');
    }

    public function edit(Hotel $hotel): View
    {
        $this->authorize('update', $hotel);

        $destinations = $this->service->destinations();

        return view('hotels.edit', compact('hotel', 'destinations'));
    }

    public function update(UpdateHotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $this->service->update($hotel, $request->validated());

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно оновлено!');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $this->authorize('delete', $hotel);

        try {
            $this->service->delete($hotel);
        } catch (\DomainException $exception) {
            return redirect()->route('hotels.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('hotels.index')
            ->with('success', 'Готель успішно видалено!');
    }
}
