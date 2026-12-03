<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Requests\Payment\UpdatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\PaymentService;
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

class PaymentApiController extends Controller
{
    public function __construct(private readonly PaymentService $service) {}

    // OPENAPI BEGIN
    #[Get(path: '/payments', operationId: 'PaymentApiController_index', summary: 'List Payments', tags: ['Payments'], security: [['bearerAuth' => []]], description: 'Manager access. Payment date is required for paid and refunded statuses.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
        new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
        new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30'),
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
        $this->authorize('viewAny', Payment::class);

        return PaymentResource::collection($this->service->paginate());
    }

    // OPENAPI BEGIN
    #[Get(path: '/payments/{payment}', operationId: 'PaymentApiController_show', summary: 'Get Payments by ID', tags: ['Payments'], security: [['bearerAuth' => []]], description: 'Manager access. Payment date is required for paid and refunded statuses.', parameters: [new Parameter(name: 'payment', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
        new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
        new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30'),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(Payment $payment): PaymentResource
    {
        $this->authorize('view', $payment);

        return new PaymentResource($payment);
    }

    // OPENAPI BEGIN
    #[Post(path: '/payments', operationId: 'PaymentApiController_store', summary: 'Create Payments', tags: ['Payments'], security: [['bearerAuth' => []]], description: 'Manager access. Payment date is required for paid and refunded statuses.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
        new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
        new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30')], required: ['booking_id', 'amount', 'method', 'status'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'booking_id', type: 'integer', minimum: 1),
            new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
            new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
            new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
            new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(StorePaymentRequest $request): JsonResponse
    {
        $data = $request->validated();

        $payment = $this->service->create($data);

        return (new PaymentResource($payment))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/payments/{payment}', operationId: 'PaymentApiController_update', summary: 'Update Payments', tags: ['Payments'], security: [['bearerAuth' => []]], description: 'Manager access. Payment date is required for paid and refunded statuses.', parameters: [new Parameter(name: 'payment', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'booking_id', type: 'integer', minimum: 1),
        new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
        new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
        new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
        new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30')], required: ['booking_id', 'amount', 'method', 'status'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'booking_id', type: 'integer', minimum: 1),
            new Property(property: 'amount', type: 'number', minimum: 0.01, maximum: 99999999.99, description: 'Up to two decimal places.'),
            new Property(property: 'method', type: 'string', enum: ['cash', 'card', 'bank_transfer']),
            new Property(property: 'status', type: 'string', enum: ['pending', 'paid', 'failed', 'refunded', 'cancelled']),
            new Property(property: 'paid_at', type: 'string', nullable: true, example: '2026-12-02T15:30'),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        UpdatePaymentRequest $request,
        Payment $payment
    ): PaymentResource {
        $data = $request->validated();

        return new PaymentResource($this->service->update($payment, $data));
    }

    // OPENAPI BEGIN
    #[Delete(path: '/payments/{payment}', operationId: 'PaymentApiController_destroy', summary: 'Delete Payments', tags: ['Payments'], security: [['bearerAuth' => []]], description: 'Manager access. Payment date is required for paid and refunded statuses.', parameters: [new Parameter(name: 'payment', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(Payment $payment): Response
    {
        $this->authorize('delete', $payment);

        $this->service->delete($payment);

        return response()->noContent();
    }
}
