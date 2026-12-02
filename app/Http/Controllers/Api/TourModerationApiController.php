<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourModerationRequest;
use App\Http\Resources\TourModerationRecordResource;
use App\Models\Tour;
use App\Models\TourModerationRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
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
    // OPENAPI BEGIN
    #[Get(path: '/tours/{id}/moderation', operationId: 'TourModerationApiController_index', summary: 'List Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'id', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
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
    public function index(string $id): AnonymousResourceCollection
    {
        $this->authorize('viewAny', TourModerationRecord::class);

        $tour = Tour::findOrFail($id);

        return TourModerationRecordResource::collection(
            $tour->moderationRecords()
                ->orderByDesc('id')
                ->paginate(10)
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/tours/{id}/moderation/{recordId}', operationId: 'TourModerationApiController_show', summary: 'Get Moderation by ID', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'id', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'recordId', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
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
        string $id,
        string $recordId
    ): TourModerationRecordResource {
        $this->authorize('viewAny', TourModerationRecord::class);

        $tour = Tour::findOrFail($id);

        $record = $tour->moderationRecords()
            ->findOrFail($recordId);

        $this->authorize('view', $record);

        return new TourModerationRecordResource($record);
    }

    // OPENAPI BEGIN
    #[Post(path: '/tours/{id}/moderation', operationId: 'TourModerationApiController_store', summary: 'Create Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'id', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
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
        TourModerationRequest $request,
        string $id
    ): JsonResponse {
        $this->authorize('create', TourModerationRecord::class);

        $tour = Tour::findOrFail($id);

        $data = $request->validated();

        $data['moderator_id'] = $request->user()->id;

        $record = DB::transaction(function () use ($tour, $data) {
            $record = $tour->moderationRecords()->create($data);

            $this->updateTourStatus($tour);

            return $record;
        });

        return (new TourModerationRecordResource($record))
            ->response()
            ->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/tours/{id}/moderation/{recordId}', operationId: 'TourModerationApiController_update', summary: 'Update Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'id', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'recordId', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'decision', type: 'string', enum: ['approved', 'rejected']),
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
        TourModerationRequest $request,
        string $id,
        string $recordId
    ): TourModerationRecordResource {
        $tour = Tour::findOrFail($id);

        $record = $tour->moderationRecords()
            ->findOrFail($recordId);

        $this->authorize('update', $record);

        DB::transaction(function () use ($tour, $record, $request) {
            $record->update($request->validated());

            $this->updateTourStatus($tour);
        });

        return new TourModerationRecordResource($record->refresh());
    }

    // OPENAPI BEGIN
    #[Delete(path: '/tours/{id}/moderation/{recordId}', operationId: 'TourModerationApiController_destroy', summary: 'Delete Moderation', tags: ['Moderation'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'id', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1)),
        new Parameter(name: 'recordId', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
            new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(
        string $id,
        string $recordId
    ): Response {
        $this->authorize('viewAny', TourModerationRecord::class);

        $tour = Tour::findOrFail($id);

        $record = $tour->moderationRecords()
            ->findOrFail($recordId);

        $this->authorize('delete', $record);

        DB::transaction(function () use ($tour, $record) {
            $record->delete();

            $this->updateTourStatus($tour);
        });

        return response()->noContent();
    }

    private function updateTourStatus(Tour $tour): void
    {
        $latestRecord = $tour->moderationRecords()
            ->orderByDesc('id')
            ->first();

        $tour->update([
            'status' => $latestRecord?->decision === 'approved'
                ? 'published'
                : 'draft',
        ]);
    }
}
