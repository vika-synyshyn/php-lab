<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Traveler\StoreTravelerRequest;
use App\Http\Requests\Traveler\UpdateTravelerRequest;
use App\Http\Resources\TravelerResource;
use App\Models\Traveler;
use App\Services\TravelerService;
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

class TravelerApiController extends Controller
{
    public function __construct(private readonly TravelerService $service) {}

    // OPENAPI BEGIN
    #[Get(path: '/travelers', operationId: 'TravelerApiController_index', summary: 'List Travelers', tags: ['Travelers'], security: [['bearerAuth' => []]], description: 'Managers manage travelers; customers access and manage travelers of their own bookings.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'first_name', type: 'string', maxLength: 255),
        new Property(property: 'last_name', type: 'string', maxLength: 255),
        new Property(property: 'birth_date', type: 'string', format: 'date'),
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
        $this->authorize('viewAny', Traveler::class);

        return TravelerResource::collection($this->service->paginate($request->user()));
    }

    // OPENAPI BEGIN
    #[Get(path: '/travelers/{traveler}', operationId: 'TravelerApiController_show', summary: 'Get Travelers by ID', tags: ['Travelers'], security: [['bearerAuth' => []]], description: 'Managers manage travelers; customers access and manage travelers of their own bookings.', parameters: [new Parameter(name: 'traveler', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'first_name', type: 'string', maxLength: 255),
        new Property(property: 'last_name', type: 'string', maxLength: 255),
        new Property(property: 'birth_date', type: 'string', format: 'date'),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(Traveler $traveler): TravelerResource
    {
        $this->authorize('view', $traveler);

        return new TravelerResource($traveler);
    }

    // OPENAPI BEGIN
    #[Post(path: '/travelers', operationId: 'TravelerApiController_store', summary: 'Create Travelers', tags: ['Travelers'], security: [['bearerAuth' => []]], description: 'Managers manage travelers; customers access and manage travelers of their own bookings.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'first_name', type: 'string', maxLength: 255),
        new Property(property: 'last_name', type: 'string', maxLength: 255),
        new Property(property: 'birth_date', type: 'string', format: 'date')], required: ['booking_id', 'first_name', 'last_name', 'birth_date'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'booking_id', type: 'integer', minimum: 1),
            new Property(property: 'first_name', type: 'string', maxLength: 255),
            new Property(property: 'last_name', type: 'string', maxLength: 255),
            new Property(property: 'birth_date', type: 'string', format: 'date'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(StoreTravelerRequest $request): JsonResponse
    {
        $data = $request->validated();

        $traveler = $this->service->create($data);

        return (new TravelerResource($traveler))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/travelers/{traveler}', operationId: 'TravelerApiController_update', summary: 'Update Travelers', tags: ['Travelers'], security: [['bearerAuth' => []]], description: 'Managers manage travelers; customers access and manage travelers of their own bookings.', parameters: [new Parameter(name: 'traveler', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'first_name', type: 'string', maxLength: 255),
        new Property(property: 'last_name', type: 'string', maxLength: 255),
        new Property(property: 'birth_date', type: 'string', format: 'date')], required: ['booking_id', 'first_name', 'last_name', 'birth_date'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'booking_id', type: 'integer', minimum: 1),
            new Property(property: 'first_name', type: 'string', maxLength: 255),
            new Property(property: 'last_name', type: 'string', maxLength: 255),
            new Property(property: 'birth_date', type: 'string', format: 'date'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        UpdateTravelerRequest $request,
        Traveler $traveler
    ): TravelerResource {
        $data = $request->validated();

        return new TravelerResource($this->service->update($traveler, $data));
    }

    // OPENAPI BEGIN
    #[Delete(path: '/travelers/{traveler}', operationId: 'TravelerApiController_destroy', summary: 'Delete Travelers', tags: ['Travelers'], security: [['bearerAuth' => []]], description: 'Managers manage travelers; customers access and manage travelers of their own bookings.', parameters: [new Parameter(name: 'traveler', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(Traveler $traveler): Response
    {
        $this->authorize('delete', $traveler);

        $this->service->delete($traveler);

        return response()->noContent();
    }
}
