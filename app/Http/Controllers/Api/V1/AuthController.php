<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Post;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\RequestBody;
use OpenApi\Attributes\Response;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $service) {}

    // OPENAPI BEGIN
    #[Post(path: '/register', operationId: 'AuthController_register', summary: 'Register customer', tags: ['Authentication'], security: [], description: 'Laravel Sanctum authentication.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [
        new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email'),
        new Property(property: 'password', type: 'string', format: 'password', minLength: 8, writeOnly: true),
        new Property(property: 'password_confirmation', type: 'string', format: 'password', writeOnly: true),
    ], required: ['full_name', 'email', 'password', 'password_confirmation'])), responses: [
        new Response(response: 201, description: 'Authentication successful', content: new JsonContent(type: 'object', properties: [
            new Property(property: 'user', type: 'object', properties: [
                new Property(property: 'id', type: 'integer'),
                new Property(property: 'full_name', type: 'string', maxLength: 255),
                new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
                new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
                new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ]),
            new Property(property: 'token', type: 'string'),
        ])),
        new Response(response: 422, description: 'Validation Error'),
        new Response(response: 429, description: 'Too Many Requests'),
    ])]
    // OPENAPI END
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->service->register($request->validated());

        return response()->json([
            'user' => new UserResource($user),
            'token' => $this->service->createToken($user),
        ], 201);
    }

    // OPENAPI BEGIN
    #[Post(path: '/login', operationId: 'AuthController_login', summary: 'Authenticate and issue Sanctum token', tags: ['Authentication'], security: [], description: 'Laravel Sanctum authentication.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [
        new Property(property: 'email', type: 'string', format: 'email', example: 'manager1@example.test'),
        new Property(property: 'password', type: 'string', format: 'password', writeOnly: true),
    ], required: ['email', 'password'])), responses: [
        new Response(response: 200, description: 'Authentication successful', content: new JsonContent(type: 'object', properties: [
            new Property(property: 'user', type: 'object', properties: [
                new Property(property: 'id', type: 'integer'),
                new Property(property: 'full_name', type: 'string', maxLength: 255),
                new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
                new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
                new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
                new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            ]),
            new Property(property: 'token', type: 'string'),
        ])),
        new Response(response: 422, description: 'Validation Error'),
        new Response(response: 429, description: 'Too Many Requests'),
    ])]
    // OPENAPI END
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = $this->service->authenticate(
            $data['email'],
            $data['password']
        );

        return response()->json([
            'user' => new UserResource($user),
            'token' => $this->service->createToken($user),
        ]);
    }

    // OPENAPI BEGIN
    #[Post(path: '/logout', operationId: 'AuthController_logout', summary: 'Revoke current access token', tags: ['Authentication'], security: [['bearerAuth' => []]], description: 'Laravel Sanctum authentication.', responses: [
        new Response(response: 200, description: 'Logged out', content: new JsonContent(type: 'object', properties: [
            new Property(property: 'message', type: 'string'),
        ])),
        new Response(response: 401, description: 'Unauthenticated'),
    ])]
    // OPENAPI END
    public function logout(Request $request): JsonResponse
    {
        $this->service->revokeCurrentToken($request->user());

        return response()->json([
            'message' => 'Вихід виконано успішно.',
        ]);
    }
}
