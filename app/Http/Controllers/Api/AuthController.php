<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Post;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\RequestBody;
use OpenApi\Attributes\Response;

class AuthController extends Controller
{
    // OPENAPI BEGIN
    #[Post(path: '/register', operationId: 'AuthController_register', summary: 'Register customer', tags: ['Authentication'], security: [], description: 'Laravel Sanctum authentication.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'full_name', type: 'string', maxLength: 255),
        new Property(property: 'email', type: 'string', format: 'email'),
        new Property(property: 'password', type: 'string', format: 'password', minLength: 8, writeOnly: true),
        new Property(property: 'password_confirmation', type: 'string', format: 'password', writeOnly: true)], required: ['full_name', 'email', 'password', 'password_confirmation'])), responses: [new Response(response: 201, description: 'Authentication successful', content: new JsonContent(type: 'object', properties: [new Property(property: 'user', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'full_name', type: 'string', maxLength: 255),
            new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
            new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true)]),
            new Property(property: 'token', type: 'string')])),
            new Response(response: 422, description: 'Validation Error'),
            new Response(response: 429, description: 'Too Many Requests')])]
    // OPENAPI END
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    // OPENAPI BEGIN
    #[Post(path: '/login', operationId: 'AuthController_login', summary: 'Authenticate and issue Sanctum token', tags: ['Authentication'], security: [], description: 'Laravel Sanctum authentication.', requestBody: new RequestBody(required: true, content: new JsonContent(type: 'object', properties: [new Property(property: 'email', type: 'string', format: 'email', example: 'manager1@example.test'),
        new Property(property: 'password', type: 'string', format: 'password', writeOnly: true)], required: ['email', 'password'])), responses: [new Response(response: 200, description: 'Authentication successful', content: new JsonContent(type: 'object', properties: [new Property(property: 'user', type: 'object', properties: [new Property(property: 'id', type: 'integer'),
            new Property(property: 'full_name', type: 'string', maxLength: 255),
            new Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
            new Property(property: 'role', type: 'string', enum: ['customer', 'manager', 'admin']),
            new Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
            new Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true)]),
            new Property(property: 'token', type: 'string')])),
            new Response(response: 422, description: 'Validation Error'),
            new Response(response: 429, description: 'Too Many Requests')])]
    // OPENAPI END
    public function login(LoginRequest $request)
    {
        $request->validated();

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Невірний email або пароль.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    // OPENAPI BEGIN
    #[Post(path: '/logout', operationId: 'AuthController_logout', summary: 'Revoke current access token', tags: ['Authentication'], security: [['bearerAuth' => []]], description: 'Laravel Sanctum authentication.', responses: [new Response(response: 200, description: 'Logged out', content: new JsonContent(type: 'object', properties: [new Property(property: 'message', type: 'string')])),
        new Response(response: 401, description: 'Unauthenticated')])]
    // OPENAPI END
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Вихід виконано успішно.',
        ]);
    }
}
