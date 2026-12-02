<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TravelerRequest;
use App\Http\Resources\TravelerResource;
use App\Models\Traveler;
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

class TravelerApiController extends Controller
{
    private function query(Request $request): Builder
    {
        $query = Traveler::query();

        if ($request->user()->role === 'customer') {
            $query->whereHas('booking', fn ($query) => $query->where('user_id', $request->user()->id));
        }

        return $query;
    }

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

        return TravelerResource::collection(
            $this->query($request)
                ->orderByDesc('id')
                ->paginate(10)
        );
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

        return new TravelerResource(
            $traveler->load([])
        );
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
    public function store(TravelerRequest $request): JsonResponse
    {
        $this->authorize('create', Traveler::class);

        $data = $request->validated();

        $traveler = Traveler::create($data);

        return (new TravelerResource(
            $traveler->load([])
        ))->response()->setStatusCode(201);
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
        TravelerRequest $request,
        Traveler $traveler
    ): TravelerResource {
        $this->authorize('update', $traveler);

        $data = $request->validated();

        $traveler->update($data);

        return new TravelerResource(
            $traveler->refresh()->load([])
        );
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

        $traveler->delete();

        return response()->noContent();
    }
}
