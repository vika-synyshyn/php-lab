<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class HotelApiController extends Controller
{
    #[OA\Get(path: '/hotels', operationId: 'HotelApiController_index', summary: 'List Hotels', tags: ['Hotels'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'id', type: 'integer'),
                    new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
                    new OA\Property(property: 'name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
                    new OA\Property(property: 'address', type: 'string', maxLength: 255),
                    new OA\Property(property: 'destination', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'country', type: 'string'), new OA\Property(property: 'region', type: 'string'), new OA\Property(property: 'city', type: 'string')]),
                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                    new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
                ])),
                new OA\Property(property: 'links', type: 'object', properties: [
                    new OA\Property(property: 'first', type: 'string'),
                    new OA\Property(property: 'last', type: 'string'),
                    new OA\Property(property: 'prev', type: 'string', nullable: true),
                    new OA\Property(property: 'next', type: 'string', nullable: true),
                ]),
                new OA\Property(property: 'meta', type: 'object', properties: [
                    new OA\Property(property: 'current_page', type: 'integer'),
                    new OA\Property(property: 'last_page', type: 'integer'),
                    new OA\Property(property: 'per_page', type: 'integer'),
                    new OA\Property(property: 'total', type: 'integer'),
                ]),
            ])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Hotel::class);

        return HotelResource::collection(
            Hotel::query()->with(['destination'])->orderByDesc('id')->paginate(10)
        );
    }

    #[OA\Get(path: '/hotels/{hotel}', operationId: 'HotelApiController_show', summary: 'Get Hotels by ID', tags: ['Hotels'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'hotel', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
                new OA\Property(property: 'address', type: 'string', maxLength: 255),
                new OA\Property(property: 'destination', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'country', type: 'string'), new OA\Property(property: 'region', type: 'string'), new OA\Property(property: 'city', type: 'string')]),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
        ]
    )]
    public function show(Hotel $hotel): HotelResource
    {
        $this->authorize('view', $hotel);

        return new HotelResource($hotel->load(['destination']));
    }

    #[OA\Post(path: '/hotels', operationId: 'HotelApiController_store', summary: 'Create Hotels', tags: ['Hotels'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['destination_id', 'name', 'stars', 'address'], properties: [
            new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
            new OA\Property(property: 'name', type: 'string', maxLength: 255),
            new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
            new OA\Property(property: 'address', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
                new OA\Property(property: 'address', type: 'string', maxLength: 255),
                new OA\Property(property: 'destination', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'country', type: 'string'), new OA\Property(property: 'region', type: 'string'), new OA\Property(property: 'city', type: 'string')]),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function store(HotelRequest $request): JsonResponse
    {
        $this->authorize('create', Hotel::class);

        $hotel = Hotel::create($request->validated());

        return (new HotelResource($hotel->load(['destination'])))
            ->response()->setStatusCode(201);
    }

    #[OA\Put(path: '/hotels/{hotel}', operationId: 'HotelApiController_update', summary: 'Update Hotels', tags: ['Hotels'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'hotel', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['destination_id', 'name', 'stars', 'address'], properties: [
            new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
            new OA\Property(property: 'name', type: 'string', maxLength: 255),
            new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
            new OA\Property(property: 'address', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'destination_id', type: 'integer', minimum: 1),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'stars', type: 'integer', minimum: 1, maximum: 5),
                new OA\Property(property: 'address', type: 'string', maxLength: 255),
                new OA\Property(property: 'destination', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'country', type: 'string'), new OA\Property(property: 'region', type: 'string'), new OA\Property(property: 'city', type: 'string')]),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function update(HotelRequest $request, Hotel $hotel): HotelResource
    {
        $this->authorize('update', $hotel);

        $hotel->update($request->validated());

        return new HotelResource($hotel->refresh()->load(['destination']));
    }

    #[OA\Delete(path: '/hotels/{hotel}', operationId: 'HotelApiController_destroy', summary: 'Delete Hotels', tags: ['Hotels'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'hotel', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 204, description: 'No Content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 409, description: 'Related records prevent deletion'),
        ]
    )]
    public function destroy(Hotel $hotel): Response
    {
        $this->authorize('delete', $hotel);

        abort_if($hotel->tours()->exists(), 409, 'Запис має пов’язані дані.');

        $hotel->delete();

        return response()->noContent();
    }
}
