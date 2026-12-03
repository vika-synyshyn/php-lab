<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourSearchRequest;
use App\Http\Resources\TourResource;
use App\Services\TourService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class TourSearchController extends Controller
{
    public function __construct(private readonly TourService $service) {}

    public function search(
        TourSearchRequest $request
    ): View|JsonResponse {
        $filters = $request->validated();

        $tours = $this->service
            ->paginate($request->user(), $filters, true)
            ->withQueryString();

        if ($request->expectsJson()) {
            return TourResource::collection($tours)->additional([
                'status' => 'success',
                'count' => $tours->total(),
                'filters' => $filters,
            ])->response();
        }

        $destinations = $this->service->destinations();

        return view(
            'tours.search',
            compact('tours', 'destinations', 'filters')
        );
    }
}
