<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'application' => 'Tour Operator System',
            'timestamp' => now()->toIso8601String(),
        ], 200);
    }
}
