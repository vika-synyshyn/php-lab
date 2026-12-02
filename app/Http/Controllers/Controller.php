<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'API туристичного агентства',
    description: 'Документація REST API автоматизованої інформаційної системи туристичного агентства'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000/api/v1',
    description: 'Локальний сервер розробки'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer'
)]
abstract class Controller
{
    use AuthorizesRequests;
}
