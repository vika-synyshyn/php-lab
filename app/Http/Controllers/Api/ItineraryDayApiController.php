<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItineraryDayRequest;
use App\Http\Resources\ItineraryDayResource;
use App\Models\ItineraryDay;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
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

class ItineraryDayApiController extends Controller
{
    private function query(Request $request): Builder
    {
        $query = ItineraryDay::query()->with([]);

        $query->whereHas('tour', function ($query) use ($request) {
            if ($request->user()->role === 'manager') {
                $query->where('manager_id', $request->user()->id);
            } elseif ($request->user()->role === 'customer') {
                $query->where('status', 'published');
            }
        });

        return $query;
    }

    // OPENAPI BEGIN
    #[Get(path: '/itinerary', operationId: 'ItineraryDayApiController_index', summary: 'List Itinerary', tags: ['Itinerary'], security: [['bearerAuth' => []]], description: 'Customers read itinerary days of published tours; managers read their own itineraries; administrators can read all itineraries.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'day_number', type: 'integer', minimum: 1),
        new Property(property: 'title', type: 'string', maxLength: 255),
        new Property(property: 'activities', type: 'string'),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])),
        new Property(property: 'links', type: 'object', properties: [new Property(property: 'first', type: 'string'),
            new Property(property: 'last', type: 'string'),
            new Property(property: 'prev', type: 'string', nullable: true),
            new Property(property: 'next', type: 'string', nullable: true)]),
        new Property(property: 'meta', type: 'object', properties: [new Property(property: 'current_page', type: 'integer'),
            new Property(property: 'last_page', type: 'integer'),
            new Property(property: 'per_page', type: 'integer'),
            new Property(property: 'total', type: 'integer')])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden')])]
    // OPENAPI END
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', ItineraryDay::class);

        return ItineraryDayResource::collection(
            $this->query($request)
                ->orderByDesc('id')
                ->paginate(10)
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/itinerary/{day}', operationId: 'ItineraryDayApiController_show', summary: 'Get Itinerary by ID', tags: ['Itinerary'], security: [['bearerAuth' => []]], description: 'Customers read itinerary days of published tours; managers read their own itineraries; administrators can read all itineraries.', parameters: [new Parameter(name: 'day', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'day_number', type: 'integer', minimum: 1),
        new Property(property: 'title', type: 'string', maxLength: 255),
        new Property(property: 'activities', type: 'string'),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(ItineraryDay $day): ItineraryDayResource
    {
        $this->authorize('view', $day);

        return new ItineraryDayResource(
            $day->load([])
        );
    }

    // OPENAPI BEGIN
    #[Post(path: '/itinerary', operationId: 'ItineraryDayApiController_store', summary: 'Create Itinerary', tags: ['Itinerary'], security: [['bearerAuth' => []]], description: 'Manager access to itinerary days of owned tours. Day number must be unique within the tour and must not exceed its duration.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'day_number', type: 'integer', minimum: 1),
        new Property(property: 'title', type: 'string', maxLength: 255),
        new Property(property: 'activities', type: 'string')], required: ['tour_id', 'day_number', 'title', 'activities'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer', minimum: 1),
            new Property(property: 'day_number', type: 'integer', minimum: 1),
            new Property(property: 'title', type: 'string', maxLength: 255),
            new Property(property: 'activities', type: 'string'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(ItineraryDayRequest $request): JsonResponse
    {
        $this->authorize('create', ItineraryDay::class);

        $data = $request->validated();

        $this->authorize(
            'update',
            Tour::findOrFail($data['tour_id'])
        );

        $day = ItineraryDay::create($data);

        return (new ItineraryDayResource(
            $day->load([])
        ))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/itinerary/{day}', operationId: 'ItineraryDayApiController_update', summary: 'Update Itinerary', tags: ['Itinerary'], security: [['bearerAuth' => []]], description: 'Manager access to itinerary days of owned tours. Day number must be unique within the tour and must not exceed its duration.', parameters: [new Parameter(name: 'day', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'day_number', type: 'integer', minimum: 1),
        new Property(property: 'title', type: 'string', maxLength: 255),
        new Property(property: 'activities', type: 'string')], required: ['tour_id', 'day_number', 'title', 'activities'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer', minimum: 1),
            new Property(property: 'day_number', type: 'integer', minimum: 1),
            new Property(property: 'title', type: 'string', maxLength: 255),
            new Property(property: 'activities', type: 'string'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        ItineraryDayRequest $request,
        ItineraryDay $day
    ): ItineraryDayResource {
        $this->authorize('update', $day);

        $data = $request->validated();

        $this->authorize(
            'update',
            Tour::findOrFail($data['tour_id'])
        );

        $day->update($data);

        return new ItineraryDayResource(
            $day->refresh()->load([])
        );
    }

    // OPENAPI BEGIN
    #[Delete(path: '/itinerary/{day}', operationId: 'ItineraryDayApiController_destroy', summary: 'Delete Itinerary', tags: ['Itinerary'], security: [['bearerAuth' => []]], description: 'Manager access to itinerary days of owned tours. Day number must be unique within the tour and must not exceed its duration.', parameters: [new Parameter(name: 'day', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(ItineraryDay $day): Response
    {
        $this->authorize('delete', $day);

        $day->delete();

        return response()->noContent();
    }
}
