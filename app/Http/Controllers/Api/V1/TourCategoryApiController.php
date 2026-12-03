<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourCategory\StoreTourCategoryRequest;
use App\Http\Requests\TourCategory\UpdateTourCategoryRequest;
use App\Http\Resources\TourCategoryResource;
use App\Models\TourCategory;
use App\Services\TourCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TourCategoryApiController extends Controller
{
    public function __construct(private readonly TourCategoryService $service) {}

    #[OA\Get(path: '/categories', operationId: 'TourCategoryApiController_index', summary: 'List Categories', tags: ['Categories'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                    new OA\Property(property: 'id', type: 'integer'),
                    new OA\Property(property: 'name', type: 'string', maxLength: 255),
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
        $this->authorize('viewAny', TourCategory::class);

        return TourCategoryResource::collection($this->service->paginate());
    }

    #[OA\Get(path: '/categories/{category}', operationId: 'TourCategoryApiController_show', summary: 'Get Categories by ID', tags: ['Categories'], security: [['bearerAuth' => []]],
        description: 'Managers and administrators may read dictionary records.',
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
        ]
    )]
    public function show(TourCategory $category): TourCategoryResource
    {
        $this->authorize('view', $category);

        return new TourCategoryResource($category);
    }

    #[OA\Post(path: '/categories', operationId: 'TourCategoryApiController_store', summary: 'Create Categories', tags: ['Categories'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name'], properties: [
            new OA\Property(property: 'name', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function store(StoreTourCategoryRequest $request): JsonResponse
    {
        $category = $this->service->create($request->validated());

        return (new TourCategoryResource($category))->response()->setStatusCode(201);
    }

    #[OA\Put(path: '/categories/{category}', operationId: 'TourCategoryApiController_update', summary: 'Update Categories', tags: ['Categories'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['name'], properties: [
            new OA\Property(property: 'name', type: 'string', maxLength: 255),
        ])),
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: 'id', type: 'integer'),
                new OA\Property(property: 'name', type: 'string', maxLength: 255),
                new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ])])),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function update(UpdateTourCategoryRequest $request, TourCategory $category): TourCategoryResource
    {
        return new TourCategoryResource($this->service->update($category, $request->validated()));
    }

    #[OA\Delete(path: '/categories/{category}', operationId: 'TourCategoryApiController_destroy', summary: 'Delete Categories', tags: ['Categories'], security: [['bearerAuth' => []]],
        description: 'Only administrators may create, update or delete dictionary records.',
        parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
        responses: [
            new OA\Response(response: 204, description: 'No Content'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not Found'),
            new OA\Response(response: 409, description: 'Related records prevent deletion'),
        ]
    )]
    public function destroy(TourCategory $category): Response
    {
        $this->authorize('delete', $category);

        try {
            $this->service->delete($category);
        } catch (\DomainException $exception) {
            abort(409, $exception->getMessage());
        }

        return response()->noContent();
    }
}
