<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourRequest;
use App\Http\Requests\TourSearchRequest;
use App\Http\Resources\TourResource;
use App\Models\Tour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes\Delete;
use OpenApi\Attributes\Get;
use OpenApi\Attributes\Items;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Parameter;
use OpenApi\Attributes\Post;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\Put;
use OpenApi\Attributes\RequestBody;
use OpenApi\Attributes\Schema;

class TourApiController extends Controller
{
    // OPENAPI BEGIN
    #[Get(path: '/tours', operationId: 'TourApiController_index', summary: 'List Tours', tags: ['Tours'], security: [], description: 'Public read access to published tours; manager-only creation; owner-only update and delete. An optional Bearer token permits manager access to draft tours.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1)),
        new Parameter(name: 'destination_id', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'max_price', in: 'query', required: false, schema: new Schema(type: 'number', minimum: 0, maximum: 99999999.99)),
        new Parameter(name: 'duration_days', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, maximum: 4294967295))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'title', type: 'string'),
            new Property(property: 'description', type: 'string', nullable: true),
            new Property(property: 'duration_days', type: 'integer'),
            new Property(property: 'base_price', type: 'number'),
            new Property(property: 'status', type: 'string'),
            new Property(property: 'owner_id', type: 'integer'),
            new Property(property: 'category', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string')]),
            new Property(property: 'destination', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'country', type: 'string'),
                new Property(property: 'region', type: 'string'),
                new Property(property: 'city', type: 'string')]),
            new Property(property: 'hotels', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string'),
                new Property(property: 'stars', type: 'integer')])),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true)])),
            new Property(property: 'links', type: 'object', properties: [new Property(property: 'first', type: 'string'),
                new Property(property: 'last', type: 'string'),
                new Property(property: 'prev', type: 'string', nullable: true),
                new Property(property: 'next', type: 'string', nullable: true)]),
            new Property(property: 'meta', type: 'object', properties: [new Property(property: 'current_page', type: 'integer'),
                new Property(property: 'last_page', type: 'integer'),
                new Property(property: 'per_page', type: 'integer'),
                new Property(property: 'total', type: 'integer')])])),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function index(TourSearchRequest $request): AnonymousResourceCollection
    {
        $user = auth('sanctum')->user();

        Gate::forUser($user)->authorize(
            'viewAny',
            Tour::class
        );

        $query = Tour::with([
            'category',
            'destination',
            'hotels',
        ]);

        if (! in_array($user?->role, ['manager', 'admin'])) {
            $query->where('status', 'published');
        }

        $filters = $request->validated();

        if (isset($filters['destination_id'])) {
            $query->where('destination_id', $filters['destination_id']);
        }

        if (isset($filters['max_price'])) {
            $query->where('base_price', '<=', $filters['max_price']);
        }

        if (isset($filters['duration_days'])) {
            $query->where('duration_days', $filters['duration_days']);
        }

        return TourResource::collection(
            $query->orderByDesc('id')->paginate(10)->withQueryString()
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/tours/{tour}', operationId: 'TourApiController_show', summary: 'Get Tours by ID', tags: ['Tours'], security: [], description: 'Public read access to published tours; manager-only creation; owner-only update and delete. An optional Bearer token permits manager access to draft tours.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'title', type: 'string'),
        new Property(property: 'description', type: 'string', nullable: true),
        new Property(property: 'duration_days', type: 'integer'),
        new Property(property: 'base_price', type: 'number'),
        new Property(property: 'status', type: 'string'),
        new Property(property: 'owner_id', type: 'integer'),
        new Property(property: 'category', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'name', type: 'string')]),
        new Property(property: 'destination', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'country', type: 'string'),
            new Property(property: 'region', type: 'string'),
            new Property(property: 'city', type: 'string')]),
        new Property(property: 'hotels', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'name', type: 'string'),
            new Property(property: 'stars', type: 'integer')])),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(Tour $tour): TourResource
    {
        Gate::forUser(auth('sanctum')->user())
            ->authorize('view', $tour);

        return new TourResource(
            $tour->load([
                'category',
                'destination',
                'hotels',
            ])
        );
    }

    // OPENAPI BEGIN
    #[Post(path: '/tours', operationId: 'TourApiController_store', summary: 'Create Tours', tags: ['Tours'], security: [['bearerAuth' => []]], description: 'Public read access to published tours; manager-only creation; owner-only update and delete.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'title', type: 'string', minLength: 3, maxLength: 255),
        new Property(property: 'description', type: 'string', nullable: true),
        new Property(property: 'category_id', type: 'integer', minimum: 1),
        new Property(property: 'destination_id', type: 'integer', minimum: 1),
        new Property(property: 'duration_days', type: 'integer', minimum: 1),
        new Property(property: 'base_price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'hotel_ids', type: 'array', uniqueItems: true, items: new Items(type: 'integer'))], required: ['title', 'category_id', 'destination_id', 'duration_days', 'base_price'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'title', type: 'string'),
            new Property(property: 'description', type: 'string', nullable: true),
            new Property(property: 'duration_days', type: 'integer'),
            new Property(property: 'base_price', type: 'number'),
            new Property(property: 'status', type: 'string'),
            new Property(property: 'owner_id', type: 'integer'),
            new Property(property: 'category', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string')]),
            new Property(property: 'destination', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'country', type: 'string'),
                new Property(property: 'region', type: 'string'),
                new Property(property: 'city', type: 'string')]),
            new Property(property: 'hotels', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string'),
                new Property(property: 'stars', type: 'integer')])),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(TourRequest $request): JsonResponse
    {
        $this->authorize('create', Tour::class);

        $validated = $request->validated();

        $hotelIds = $validated['hotel_ids'] ?? [];

        unset($validated['hotel_ids']);

        $validated['manager_id'] = $request->user()->id;
        $validated['status'] = 'draft';

        $tour = DB::transaction(function () use (
            $validated,
            $hotelIds
        ) {
            $tour = Tour::create($validated);

            $tour->hotels()->sync($hotelIds);

            return $tour;
        });

        return (new TourResource(
            $tour->load([
                'category',
                'destination',
                'hotels',
            ])
        ))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/tours/{tour}', operationId: 'TourApiController_update', summary: 'Update Tours', tags: ['Tours'], security: [['bearerAuth' => []]], description: 'Public read access to published tours; manager-only creation; owner-only update and delete.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'title', type: 'string', minLength: 3, maxLength: 255),
        new Property(property: 'description', type: 'string', nullable: true),
        new Property(property: 'category_id', type: 'integer', minimum: 1),
        new Property(property: 'destination_id', type: 'integer', minimum: 1),
        new Property(property: 'duration_days', type: 'integer', minimum: 1),
        new Property(property: 'base_price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'hotel_ids', type: 'array', uniqueItems: true, items: new Items(type: 'integer'))], required: ['title', 'category_id', 'destination_id', 'duration_days', 'base_price'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'title', type: 'string'),
            new Property(property: 'description', type: 'string', nullable: true),
            new Property(property: 'duration_days', type: 'integer'),
            new Property(property: 'base_price', type: 'number'),
            new Property(property: 'status', type: 'string'),
            new Property(property: 'owner_id', type: 'integer'),
            new Property(property: 'category', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string')]),
            new Property(property: 'destination', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'country', type: 'string'),
                new Property(property: 'region', type: 'string'),
                new Property(property: 'city', type: 'string')]),
            new Property(property: 'hotels', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'name', type: 'string'),
                new Property(property: 'stars', type: 'integer')])),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        TourRequest $request,
        Tour $tour
    ): TourResource {
        $this->authorize('update', $tour);

        $validated = $request->validated();

        $hotelIds = $validated['hotel_ids'] ?? null;

        unset($validated['hotel_ids']);

        DB::transaction(function () use (
            $tour,
            $validated,
            $hotelIds
        ) {
            $tour->update($validated);

            if ($hotelIds !== null) {
                $tour->hotels()->sync($hotelIds);
            }
        });

        return new TourResource(
            $tour->load([
                'category',
                'destination',
                'hotels',
            ])
        );
    }

    // OPENAPI BEGIN
    #[Delete(path: '/tours/{tour}', operationId: 'TourApiController_destroy', summary: 'Delete Tours', tags: ['Tours'], security: [['bearerAuth' => []]], description: 'Public read access to published tours; manager-only creation; owner-only update and delete.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(Tour $tour): Response
    {
        $this->authorize('delete', $tour);

        abort_if(
            $tour->departures()->whereHas('bookings')->exists(),
            409,
            'Неможливо видалити тур, оскільки він містить пов’язані бронювання.'
        );

        $tour->delete();

        return response()->noContent();
    }
}
