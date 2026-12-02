<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\TourDeparture;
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

class BookingApiController extends Controller
{
    private function query(Request $request): Builder
    {
        $query = Booking::query()->with(['departure']);

        if ($request->user()->role === 'customer') {
            $query->where('user_id', $request->user()->id);
        }

        return $query;
    }

    // OPENAPI BEGIN
    #[Get(path: '/bookings', operationId: 'BookingApiController_index', summary: 'List Bookings', tags: ['Bookings'], security: [['bearerAuth' => []]], description: 'Customers access their own bookings; managers manage bookings.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
        new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
        new Property(property: 'booking_code', type: 'string', maxLength: 255),
        new Property(property: 'group_size', type: 'integer', minimum: 1),
        new Property(property: 'total_amount', type: 'number'),
        new Property(property: 'status', type: 'string'),
        new Property(property: 'departure', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer'),
            new Property(property: 'departure_date', type: 'string', format: 'date'),
            new Property(property: 'capacity', type: 'integer'),
            new Property(property: 'price', type: 'number'),
            new Property(property: 'available_places', type: 'integer'),
            new Property(property: 'status', type: 'string')]),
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
        $this->authorize('viewAny', Booking::class);

        return BookingResource::collection(
            $this->query($request)
                ->orderByDesc('id')
                ->paginate(10)
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/bookings/{booking}', operationId: 'BookingApiController_show', summary: 'Get Bookings by ID', tags: ['Bookings'], security: [['bearerAuth' => []]], description: 'Customers access their own bookings; managers manage bookings.', parameters: [new Parameter(name: 'booking', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
        new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
        new Property(property: 'booking_code', type: 'string', maxLength: 255),
        new Property(property: 'group_size', type: 'integer', minimum: 1),
        new Property(property: 'total_amount', type: 'number'),
        new Property(property: 'status', type: 'string'),
        new Property(property: 'departure', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'tour_id', type: 'integer'),
            new Property(property: 'departure_date', type: 'string', format: 'date'),
            new Property(property: 'capacity', type: 'integer'),
            new Property(property: 'price', type: 'number'),
            new Property(property: 'available_places', type: 'integer'),
            new Property(property: 'status', type: 'string')]),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(Booking $booking): BookingResource
    {
        $this->authorize('view', $booking);

        return new BookingResource(
            $booking->load(['departure'])
        );
    }

    // OPENAPI BEGIN
    #[Post(path: '/bookings', operationId: 'BookingApiController_store', summary: 'Create Bookings', tags: ['Bookings'], security: [['bearerAuth' => []]], description: 'Customers access their own bookings; managers manage bookings.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
        new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
        new Property(property: 'booking_code', type: 'string', maxLength: 255),
        new Property(property: 'group_size', type: 'integer', minimum: 1)], required: ['tour_departure_id', 'booking_code', 'group_size'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
            new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
            new Property(property: 'booking_code', type: 'string', maxLength: 255),
            new Property(property: 'group_size', type: 'integer', minimum: 1),
            new Property(property: 'total_amount', type: 'number'),
            new Property(property: 'status', type: 'string'),
            new Property(property: 'departure', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'tour_id', type: 'integer'),
                new Property(property: 'departure_date', type: 'string', format: 'date'),
                new Property(property: 'capacity', type: 'integer'),
                new Property(property: 'price', type: 'number'),
                new Property(property: 'available_places', type: 'integer'),
                new Property(property: 'status', type: 'string')]),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(BookingRequest $request): JsonResponse
    {
        $this->authorize('create', Booking::class);

        $data = $request->validated();

        $data['total_amount'] = $this->calculateTotal($data);
        $data['status'] = 'pending';

        $booking = Booking::create($data);

        return (new BookingResource(
            $booking->load(['departure'])
        ))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/bookings/{booking}', operationId: 'BookingApiController_update', summary: 'Update Bookings', tags: ['Bookings'], security: [['bearerAuth' => []]], description: 'Customers access their own bookings; managers manage bookings.', parameters: [new Parameter(name: 'booking', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
        new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
        new Property(property: 'booking_code', type: 'string', maxLength: 255),
        new Property(property: 'group_size', type: 'integer', minimum: 1)], required: ['tour_departure_id', 'booking_code', 'group_size'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'user_id', type: 'integer', minimum: 1, description: 'Required for a manager; assigned automatically for a customer.'),
            new Property(property: 'tour_departure_id', type: 'integer', minimum: 1),
            new Property(property: 'booking_code', type: 'string', maxLength: 255),
            new Property(property: 'group_size', type: 'integer', minimum: 1),
            new Property(property: 'total_amount', type: 'number'),
            new Property(property: 'status', type: 'string'),
            new Property(property: 'departure', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
                new Property(property: 'tour_id', type: 'integer'),
                new Property(property: 'departure_date', type: 'string', format: 'date'),
                new Property(property: 'capacity', type: 'integer'),
                new Property(property: 'price', type: 'number'),
                new Property(property: 'available_places', type: 'integer'),
                new Property(property: 'status', type: 'string')]),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        BookingRequest $request,
        Booking $booking
    ): BookingResource {
        $this->authorize('update', $booking);

        $data = $request->validated();

        $data['total_amount'] = $this->calculateTotal($data);

        $booking->update($data);

        return new BookingResource(
            $booking->refresh()->load(['departure'])
        );
    }

    // OPENAPI BEGIN
    #[Delete(path: '/bookings/{booking}', operationId: 'BookingApiController_destroy', summary: 'Delete Bookings', tags: ['Bookings'], security: [['bearerAuth' => []]], description: 'Customers access their own bookings; managers manage bookings.', parameters: [new Parameter(name: 'booking', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(Booking $booking): Response
    {
        $this->authorize('delete', $booking);

        abort_if(
            $booking->payments()->exists()
                || $booking->travelers()->exists(),
            409,
            'Бронювання містить платежі або туристів.'
        );

        $booking->delete();

        return response()->noContent();
    }

    private function calculateTotal(array $data): string
    {
        $departure = TourDeparture::with('tour')
            ->findOrFail($data['tour_departure_id']);

        abort_unless(
            $departure->tour?->status === 'published',
            422,
            'Тур недоступний для бронювання.'
        );

        $size = (int) $data['group_size'];

        $price = (int) str_replace(
            '.', '', (string) $departure->price
        );

        abort_if(
            $price > intdiv(9999999999, $size),
            422,
            'Перевищено допустиму суму бронювання.'
        );

        $total = $price * $size;

        return sprintf(
            '%d.%02d',
            intdiv($total, 100),
            $total % 100
        );
    }
}
