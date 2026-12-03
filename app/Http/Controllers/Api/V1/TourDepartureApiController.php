<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourDeparture\StoreTourDepartureRequest;
use App\Http\Requests\TourDeparture\UpdateTourDepartureRequest;
use App\Http\Resources\TourDepartureResource;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Services\TourDepartureService;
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

class TourDepartureApiController extends Controller
{
    public function __construct(private readonly TourDepartureService $service) {}

    // OPENAPI BEGIN
    #[Get(path: '/departures', operationId: 'TourDepartureApiController_index', summary: 'List Departures', tags: ['Departures'], security: [['bearerAuth' => []]], description: 'Customers read scheduled departures of published tours; managers read their own departures; administrators can read all departures.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'departure_date', type: 'string', format: 'date'),
        new Property(property: 'capacity', type: 'integer', minimum: 1),
        new Property(property: 'available_places', type: 'integer', minimum: 0),
        new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled']),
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
        $this->authorize('viewAny', TourDeparture::class);

        return TourDepartureResource::collection($this->service->paginate($request->user()));
    }

    // OPENAPI BEGIN
    #[Get(path: '/departures/{departure}', operationId: 'TourDepartureApiController_show', summary: 'Get Departures by ID', tags: ['Departures'], security: [['bearerAuth' => []]], description: 'Customers read scheduled departures of published tours; managers read their own departures; administrators can read all departures.', parameters: [new Parameter(name: 'departure', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'departure_date', type: 'string', format: 'date'),
        new Property(property: 'capacity', type: 'integer', minimum: 1),
        new Property(property: 'available_places', type: 'integer', minimum: 0),
        new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled']),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(TourDeparture $departure): TourDepartureResource
    {
        $this->authorize('view', $departure);

        return new TourDepartureResource($departure);
    }

    // OPENAPI BEGIN
    #[Post(path: '/departures', operationId: 'TourDepartureApiController_store', summary: 'Create Departures', tags: ['Departures'], security: [['bearerAuth' => []]], description: 'Manager access to departures of owned tours. Available places must not exceed capacity.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'departure_date', type: 'string', format: 'date'),
        new Property(property: 'capacity', type: 'integer', minimum: 1),
        new Property(property: 'available_places', type: 'integer', minimum: 0),
        new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled'])], required: ['tour_id', 'departure_date', 'capacity', 'available_places', 'price', 'status'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer', minimum: 1),
            new Property(property: 'departure_date', type: 'string', format: 'date'),
            new Property(property: 'capacity', type: 'integer', minimum: 1),
            new Property(property: 'available_places', type: 'integer', minimum: 0),
            new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
            new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(StoreTourDepartureRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        $departure = $this->service->create($data);

        return (new TourDepartureResource($departure))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/departures/{departure}', operationId: 'TourDepartureApiController_update', summary: 'Update Departures', tags: ['Departures'], security: [['bearerAuth' => []]], description: 'Manager access to departures of owned tours. Available places must not exceed capacity.', parameters: [new Parameter(name: 'departure', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'tour_id', type: 'integer', minimum: 1),
        new Property(property: 'departure_date', type: 'string', format: 'date'),
        new Property(property: 'capacity', type: 'integer', minimum: 1),
        new Property(property: 'available_places', type: 'integer', minimum: 0),
        new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled'])], required: ['tour_id', 'departure_date', 'capacity', 'available_places', 'price', 'status'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer', minimum: 1),
            new Property(property: 'departure_date', type: 'string', format: 'date'),
            new Property(property: 'capacity', type: 'integer', minimum: 1),
            new Property(property: 'available_places', type: 'integer', minimum: 0),
            new Property(property: 'price', type: 'number', minimum: 0, maximum: 99999999.99, description: 'Up to two decimal places.'),
            new Property(property: 'status', type: 'string', enum: ['scheduled', 'completed', 'cancelled']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        UpdateTourDepartureRequest $request,
        TourDeparture $departure
    ): TourDepartureResource {
        $data = $request->validated();
        $this->authorize('update', Tour::findOrFail($data['tour_id']));

        return new TourDepartureResource($this->service->update($departure, $data));
    }

    // OPENAPI BEGIN
    #[Delete(path: '/departures/{departure}', operationId: 'TourDepartureApiController_destroy', summary: 'Delete Departures', tags: ['Departures'], security: [['bearerAuth' => []]], description: 'Manager access to departures of owned tours. Available places must not exceed capacity.', parameters: [new Parameter(name: 'departure', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(TourDeparture $departure): Response
    {
        $this->authorize('delete', $departure);

        try {
            $this->service->delete($departure);
        } catch (\DomainException $exception) {
            abort(409, $exception->getMessage());
        }

        return response()->noContent();
    }
}
