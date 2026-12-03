<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Destination\StoreDestinationRequest;
use App\Http\Requests\Destination\UpdateDestinationRequest;
use App\Models\Destination;
use App\Services\DestinationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function __construct(private readonly DestinationService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', Destination::class);

        return view('destinations.index', ['destinations' => $this->service->paginate()]);
    }

    public function create(): View
    {
        $this->authorize('create', Destination::class);

        return view('destinations.create');
    }

    public function store(StoreDestinationRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно створено!');
    }

    public function edit(Destination $destination): View
    {
        $this->authorize('update', $destination);

        return view('destinations.edit', compact('destination'));
    }

    public function update(UpdateDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $this->service->update($destination, $request->validated());

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно оновлено!');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $this->authorize('delete', $destination);

        try {
            $this->service->delete($destination);
        } catch (\DomainException $exception) {
            return redirect()->route('destinations.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно видалено!');
    }
}
