<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourModeration\StoreTourModerationRequest;
use App\Http\Requests\TourModeration\UpdateTourModerationRequest;
use App\Http\Resources\TourModerationRecordResource;
use App\Models\Tour;
use App\Models\TourModerationRecord;
use App\Services\TourModerationService;
use Illuminate\Http\JsonResponse;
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

class TourModerationApiController extends Controller
{
    public function __construct(private readonly TourModerationService $service) {}

    // OPENAPI BEGIN
    #[Get(path: '/tours/{tour}/moderation', operationId: 'TourModerationApiController_index', summary: 'List Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
            new Property(property: 'reason', type: 'string', nullable: true),
            new Property(property: 'tour_id', type: 'integer'),
            new Property(property: 'moderator_id', type: 'integer'),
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
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function index(Tour $tour): AnonymousResourceCollection
    {
        $this->authorize('viewAny', TourModerationRecord::class);

        return TourModerationRecordResource::collection(
            $this->service->paginate($tour)
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/tours/{tour}/moderation/{moderationRecord}', operationId: 'TourModerationApiController_show', summary: 'Get Moderation by ID', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'moderationRecord', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
            new Property(property: 'reason', type: 'string', nullable: true),
            new Property(property: 'tour_id', type: 'integer'),
            new Property(property: 'moderator_id', type: 'integer'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(
        Tour $tour,
        TourModerationRecord $moderationRecord
    ): TourModerationRecordResource {
        $this->authorize('viewAny', TourModerationRecord::class);

        $record = $moderationRecord;

        $this->authorize('view', $record);

        return new TourModerationRecordResource($record);
    }

    // OPENAPI BEGIN
    #[Post(path: '/tours/{tour}/moderation', operationId: 'TourModerationApiController_store', summary: 'Create Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
        new Property(property: 'reason', type: 'string', nullable: true)], required: ['decision'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
            new Property(property: 'reason', type: 'string', nullable: true),
            new Property(property: 'tour_id', type: 'integer'),
            new Property(property: 'moderator_id', type: 'integer'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(
        StoreTourModerationRequest $request,
        Tour $tour
    ): JsonResponse {
        $record = $this->service->create(
            $tour,
            $request->validated(),
            $request->user()
        );

        return (new TourModerationRecordResource($record))
            ->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/tours/{tour}/moderation/{moderationRecord}', operationId: 'TourModerationApiController_update', summary: 'Update Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'moderationRecord', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
            new Property(property: 'reason', type: 'string', nullable: true)], required: ['decision'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
                new Property(property: 'reason', type: 'string', nullable: true),
                new Property(property: 'tour_id', type: 'integer'),
                new Property(property: 'moderator_id', type: 'integer'),
                new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
                new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
                new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
                new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
                new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        UpdateTourModerationRequest $request,
        Tour $tour,
        TourModerationRecord $moderationRecord
    ): TourModerationRecordResource {
        $record = $moderationRecord;

        return new TourModerationRecordResource(
            $this->service->update($record, $request->validated())
        );
    }

    // OPENAPI BEGIN
    #[Delete(path: '/tours/{tour}/moderation/{moderationRecord}', operationId: 'TourModerationApiController_destroy', summary: 'Delete Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'tour', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'moderationRecord', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
            new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(
        Tour $tour,
        TourModerationRecord $moderationRecord
    ): Response {
        $this->authorize('viewAny', TourModerationRecord::class);

        $record = $moderationRecord;

        $this->authorize('delete', $record);

        $this->service->delete($record);

        return response()->noContent();
    }
}
