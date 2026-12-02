<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

class UserApiController extends Controller
{
    private function query(Request $request): Builder
    {
        $query = User::query()->with([]);

        return $query;
    }

    // OPENAPI BEGIN
    #[Get(path: '/users', operationId: 'UserApiController_index', summary: 'List Users', tags: ['Users'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'page', in: 'query', required: false, schema: new Schema(type: 'integer', minimum: 1, default: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'array', items: new Items(type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
        new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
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
        $this->authorize('viewAny', User::class);

        return UserResource::collection(
            $this->query($request)
                ->orderByDesc('id')
                ->paginate(10)
        );
    }

    // OPENAPI BEGIN
    #[Get(path: '/users/{user}', operationId: 'UserApiController_show', summary: 'Get Users by ID', tags: ['Users'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'user', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
        new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
        new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
        new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found')])]
    // OPENAPI END
    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource(
            $user->load([])
        );
    }

    // OPENAPI BEGIN
    #[Post(path: '/users', operationId: 'UserApiController_store', summary: 'Create Users', tags: ['Users'], security: [['bearerAuth' => []]], description: 'Administrator access.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
        new Property(property: 'password', type: 'string', format: 'password', minLength: 8, maxLength: 72, writeOnly: true),
        new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin'])], required: ['full_name', 'email', 'password', 'role'])), responses: [new \OpenApi\Attributes\Response(response: 201, description: 'Created', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'full_name', type: 'string', maxLength: 255),
            new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
            new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function store(UserRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();

        $user = User::create($data);

        return (new UserResource(
            $user->load([])
        ))->response()->setStatusCode(201);
    }

    // OPENAPI BEGIN
    #[Put(path: '/users/{user}', operationId: 'UserApiController_update', summary: 'Update Users', tags: ['Users'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'user', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
        new Property(property: 'password', type: 'string', format: 'password', minLength: 8, maxLength: 72, writeOnly: true),
        new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin'])], required: ['full_name', 'email', 'role'])), responses: [new \OpenApi\Attributes\Response(response: 200, description: 'Success', content: new JsonContent(type: 'object', properties: [new Property(property: 'data', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'full_name', type: 'string', maxLength: 255),
            new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
            new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)])])),
            new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
            new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
            new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
            new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error')])]
    // OPENAPI END
    public function update(
        UserRequest $request,
        User $user
    ): UserResource {
        $this->authorize('update', $user);

        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        abort_if(
            $request->user()->id === $user->id
                && $data['role'] !== 'admin',
            422,
            'Не можна змінити власну роль адміністратора.'
        );

        $user->update($data);

        return new UserResource(
            $user->refresh()->load([])
        );
    }

    // OPENAPI BEGIN
    #[Delete(path: '/users/{user}', operationId: 'UserApiController_destroy', summary: 'Delete Users', tags: ['Users'], security: [['bearerAuth' => []]], description: 'Administrator access.', parameters: [new Parameter(name: 'user', in: 'path', required: true, schema: new Schema(type: 'integer', minimum: 1))], responses: [new \OpenApi\Attributes\Response(response: 204, description: 'No Content'),
        new \OpenApi\Attributes\Response(response: 401, description: 'Unauthenticated'),
        new \OpenApi\Attributes\Response(response: 403, description: 'Forbidden'),
        new \OpenApi\Attributes\Response(response: 404, description: 'Not Found'),
        new \OpenApi\Attributes\Response(response: 422, description: 'Validation Error'),
        new \OpenApi\Attributes\Response(response: 409, description: 'Related records prevent deletion')])]
    // OPENAPI END
    public function destroy(User $user): Response
    {
        $this->authorize('delete', $user);

        abort_if(
            auth()->id() === $user->id,
            422,
            'Не можна видалити власний обліковий запис.'
        );

        abort_if(
            $user->tours()->exists()
                || $user->bookings()->exists()
                || $user->moderationRecords()->exists(),
            409,
            'Користувач має пов’язані записи.'
        );

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->noContent();
    }
}
