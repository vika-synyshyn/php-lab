<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DestinationRequest;
use App\Http\Resources\DestinationResource;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class DestinationApiController extends Controller
{
    #[OA\Get(path: '/destinations', operationId: 'DestinationApiController_index', summary: 'List Destinations', tags: ['Destinations'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'id', type: 'integer'),
                    new OA\Property(property: 'country', type: 'string', maxLength: 255),
                    new OA\Property(property: 'region', type: 'string', maxLength: 255),
                    new OA\Property(property: 'city', type: 'string', maxLength: 255),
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
        $this->authorize('viewAny', Destination::class);

        return DestinationResource::collection(
            Destination::query()->with([])->orderByDesc('id')->paginate(10)
        );
    }

    #[OA\Get(path: '/destinations/{destination}', operationId: 'DestinationApiController_show', summary: 'Get Destinations by ID', tags: ['Destinations'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'destination', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'country', type: 'string', maxLength: 255),
                new OA\Property(property: 'region', type: 'string', maxLength: 255),
                new OA\Property(property: 'city', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
        ]
    )]
    public function show(Destination $destination): DestinationResource
    {
        $this->authorize('view', $destination);

        return new DestinationResource($destination->load([]));
    }

    #[OA\Post(path: '/destinations', operationId: 'DestinationApiController_store', summary: 'Create Destinations', tags: ['Destinations'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['country', 'region', 'city'], properties: [
            new OA\Property(property: 'country', type: 'string', maxLength: 255),
            new OA\Property(property: 'region', type: 'string', maxLength: 255),
            new OA\Property(property: 'city', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'country', type: 'string', maxLength: 255),
                new OA\Property(property: 'region', type: 'string', maxLength: 255),
                new OA\Property(property: 'city', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function store(DestinationRequest $request): JsonResponse
    {
        $this->authorize('create', Destination::class);

        $destination = Destination::create($request->validated());

        return (new DestinationResource($destination->load([])))
            ->response()->setStatusCode(201);
    }

    #[OA\Put(path: '/destinations/{destination}', operationId: 'DestinationApiController_update', summary: 'Update Destinations', tags: ['Destinations'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'destination', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['country', 'region', 'city'], properties: [
            new OA\Property(property: 'country', type: 'string', maxLength: 255),
            new OA\Property(property: 'region', type: 'string', maxLength: 255),
            new OA\Property(property: 'city', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'country', type: 'string', maxLength: 255),
                new OA\Property(property: 'region', type: 'string', maxLength: 255),
                new OA\Property(property: 'city', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function update(DestinationRequest $request, Destination $destination): DestinationResource
    {
        $this->authorize('update', $destination);

        $destination->update($request->validated());

        return new DestinationResource($destination->refresh()->load([]));
    }

    #[OA\Delete(path: '/destinations/{destination}', operationId: 'DestinationApiController_destroy', summary: 'Delete Destinations', tags: ['Destinations'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'destination', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 204, description: 'No Content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 409, description: 'Related records prevent deletion'),
        ]
    )]
    public function destroy(Destination $destination): Response
    {
        $this->authorize('delete', $destination);

        abort_if($destination->tours()->exists() || $destination->hotels()->exists(), 409, 'Запис має пов’язані дані.');

        $destination->delete();

        return response()->noContent();
    }
}
