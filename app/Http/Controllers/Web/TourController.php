<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\DTO\TourData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\StoreTourRequest;
use App\Http\Requests\Tour\UpdateTourRequest;
use App\Models\Tour;
use App\Services\TourService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    public function __construct(private readonly TourService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Tour::class);

        return view('tours.index', [
            'tours' => $this->service->paginate($request->user()),
        ]);
    }

    public function show(Request $request, Tour $tour): View
    {
        abort_if(
            $tour->status !== 'published'
                && ! in_array($request->user()?->role, ['manager', 'admin']),
            404
        );

        $this->authorize('view', $tour);

        return view('tours.show', [
            'tour' => $this->service->details($tour),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Tour::class);

        return view('tours.create', $this->service->formOptions());
    }

    public function store(StoreTourRequest $request): RedirectResponse
    {
        $this->service->create(
            TourData::fromArray($request->validated()),
            $request->user()
        );

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно створено!');
    }

    public function edit(Tour $tour): View
    {
        $tour->load('hotels');

        $this->authorize('update', $tour);

        return view('tours.edit', ['tour' => $tour] + $this->service->formOptions());
    }

    public function update(UpdateTourRequest $request, Tour $tour): RedirectResponse
    {
        $data = $request->validated();
        $data['hotel_ids'] ??= [];

        $this->service->update($tour, TourData::fromArray($data));

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно оновлено!');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        $this->authorize('delete', $tour);

        try {
            $this->service->delete($tour);
        } catch (\DomainException $exception) {
            return redirect()->route('tours.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('tours.index')
            ->with('success', 'Туристичну пропозицію успішно видалено!');
    }
}
