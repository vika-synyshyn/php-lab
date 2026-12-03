<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingApiController;
use App\Http\Controllers\Api\V1\DestinationApiController;
use App\Http\Controllers\Api\V1\HotelApiController;
use App\Http\Controllers\Api\V1\ItineraryDayApiController;
use App\Http\Controllers\Api\V1\PaymentApiController;
use App\Http\Controllers\Api\V1\TourApiController;
use App\Http\Controllers\Api\V1\TourCategoryApiController;
use App\Http\Controllers\Api\V1\TourDepartureApiController;
use App\Http\Controllers\Api\V1\TourModerationApiController;
use App\Http\Controllers\Api\V1\TravelerApiController;
use App\Http\Controllers\Api\V1\UserApiController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

foreach ([
    'tour',
    'category',
    'destination',
    'hotel',
    'departure',
    'day',
    'booking',
    'traveler',
    'payment',
    'user',
    'moderationRecord',
] as $parameter) {
    Route::pattern($parameter, '[0-9]+');
}

Route::get('/health', HealthController::class)
    ->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login');

    Route::apiResource('tours', TourApiController::class)
        ->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::apiResource('tours', TourApiController::class)
            ->except(['index', 'show']);

        Route::apiResource('categories', TourCategoryApiController::class);

        Route::apiResource('destinations', DestinationApiController::class);

        Route::apiResource('hotels', HotelApiController::class);

        Route::apiResource('departures', TourDepartureApiController::class);

        Route::apiResource('itinerary', ItineraryDayApiController::class)
            ->parameters(['itinerary' => 'day']);

        Route::apiResource('bookings', BookingApiController::class);

        Route::apiResource('travelers', TravelerApiController::class);

        Route::apiResource('payments', PaymentApiController::class);

        Route::apiResource('users', UserApiController::class);

        Route::scopeBindings()->group(function () {
            Route::apiResource('tours.moderation', TourModerationApiController::class)
                ->parameters(['moderation' => 'moderationRecord']);
        });
    });
});
