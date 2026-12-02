<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DestinationRequest;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Destination::class);

        $destinations = Destination::withCount(['tours', 'hotels'])
            ->paginate(10);

        return view('destinations.index', compact('destinations'));
    }

    public function create(): View
    {
        $this->authorize('create', Destination::class);

        return view('destinations.create');
    }

    public function store(DestinationRequest $request): RedirectResponse
    {
        $this->authorize('create', Destination::class);

        $validated = $request->validated();

        Destination::create($validated);

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно створено!');
    }

    public function edit(Destination $destination): View
    {
        $this->authorize('update', $destination);

        return view('destinations.edit', compact('destination'));
    }

    public function update(DestinationRequest $request, Destination $destination): RedirectResponse
    {
        $this->authorize('update', $destination);

        $validated = $request->validated();

        $destination->update($validated);

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно оновлено!');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $this->authorize('delete', $destination);

        if ($destination->tours()->exists() || $destination->hotels()->exists()) {
            return redirect()->route('destinations.index')
                ->with('error', 'Напрямок містить пов’язані тури або готелі.');
        }

        $destination->delete();

        return redirect()->route('destinations.index')
            ->with('success', 'Напрямок успішно видалено!');
    }
}
