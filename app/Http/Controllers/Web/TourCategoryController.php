<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourCategory\StoreTourCategoryRequest;
use App\Http\Requests\TourCategory\UpdateTourCategoryRequest;
use App\Models\TourCategory;
use App\Services\TourCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TourCategoryController extends Controller
{
    public function __construct(private readonly TourCategoryService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', TourCategory::class);

        return view('categories.index', ['categories' => $this->service->paginate()]);
    }

    public function create(): View
    {
        $this->authorize('create', TourCategory::class);

        return view('categories.create');
    }

    public function store(StoreTourCategoryRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно створено!');
    }

    public function edit(TourCategory $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(UpdateTourCategoryRequest $request, TourCategory $category): RedirectResponse
    {
        $this->service->update($category, $request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно оновлено!');
    }

    public function destroy(TourCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        try {
            $this->service->delete($category);
        } catch (\DomainException $exception) {
            return redirect()->route('categories.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('categories.index')
            ->with('success', 'Категорію успішно видалено!');
    }
}
