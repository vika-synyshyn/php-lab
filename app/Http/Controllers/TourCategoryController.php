<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TourCategoryRequest;
use App\Models\TourCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TourCategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', TourCategory::class);

        $categories = TourCategory::withCount('tours')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        $this->authorize('create', TourCategory::class);

        return view('categories.create');
    }

    public function store(TourCategoryRequest $request): RedirectResponse
    {
        $this->authorize('create', TourCategory::class);

        $validated = $request->validated();

        TourCategory::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно створено!');
    }

    public function edit(TourCategory $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(TourCategoryRequest $request, TourCategory $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $validated = $request->validated();

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно оновлено!');
    }

    public function destroy(TourCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        if ($category->tours()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Категорія містить туристичні пропозиції.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно видалено!');
    }
}
