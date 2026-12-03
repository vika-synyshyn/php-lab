<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourModeration\StoreTourModerationRequest;
use App\Http\Requests\TourModeration\UpdateTourModerationRequest;
use App\Models\Tour;
use App\Models\TourModerationRecord;
use App\Services\TourModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourModerationController extends Controller
{
    public function __construct(private readonly TourModerationService $service) {}

    public function index(Request $request, Tour $tour): View
    {
        $this->authorize('viewAny', TourModerationRecord::class);

        $records = $this->service->paginate($tour);

        return view('moderation.index', compact('tour', 'records'));
    }

    public function create(Request $request, Tour $tour): View
    {
        $this->authorize('create', TourModerationRecord::class);

        return view('moderation.create', compact('tour'));
    }

    public function store(StoreTourModerationRequest $request, Tour $tour): RedirectResponse
    {

        $this->service->create(
            $tour,
            $request->validated(),
            $request->user()
        );

        return redirect()->route('tours.moderation.index', $tour->id)
            ->with('success', 'Результат модерації успішно збережено!');
    }

    public function edit(Request $request, Tour $tour, TourModerationRecord $moderationRecord): View
    {

        $record = $moderationRecord;

        $this->authorize('update', $record);

        return view('moderation.edit', compact('tour', 'record'));
    }

    public function update(UpdateTourModerationRequest $request, Tour $tour, TourModerationRecord $moderationRecord): RedirectResponse
    {
        $record = $moderationRecord;

        $this->service->update($record, $request->validated());

        return redirect()->route('tours.moderation.index', $tour->id)
            ->with('success', 'Результат модерації успішно оновлено!');
    }

    public function destroy(Request $request, Tour $tour, TourModerationRecord $moderationRecord): RedirectResponse
    {
        $record = $moderationRecord;

        $this->authorize('delete', $record);

        $this->service->delete($record);

        return redirect()->route('tours.moderation.index', $tour->id)
            ->with('success', 'Результат модерації успішно видалено!');
    }
}
