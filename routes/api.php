<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\DestinationApiController;
use App\Http\Controllers\Api\HotelApiController;
use App\Http\Controllers\Api\ItineraryDayApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\TourApiController;
use App\Http\Controllers\Api\TourCategoryApiController;
use App\Http\Controllers\Api\TourDepartureApiController;
use App\Http\Controllers\Api\TourModerationApiController;
use App\Http\Controllers\Api\TravelerApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::get('/tours', [TourApiController::class, 'index']);

    Route::get('/tours/{tour}', [TourApiController::class, 'show'])
        ->whereNumber('tour');

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post('/tours', [TourApiController::class, 'store']);

        Route::put('/tours/{tour}', [TourApiController::class, 'update'])
            ->whereNumber('tour');

        Route::delete('/tours/{tour}', [TourApiController::class, 'destroy'])
            ->whereNumber('tour');

        $resources = [
            'categories' => [TourCategoryApiController::class, 'category'],
            'destinations' => [DestinationApiController::class, 'destination'],
            'hotels' => [HotelApiController::class, 'hotel'],
            'departures' => [TourDepartureApiController::class, 'departure'],
            'itinerary' => [ItineraryDayApiController::class, 'day'],
            'bookings' => [BookingApiController::class, 'booking'],
            'travelers' => [TravelerApiController::class, 'traveler'],
            'payments' => [PaymentApiController::class, 'payment'],
            'users' => [UserApiController::class, 'user'],
        ];

        foreach ($resources as $path => [$controller, $parameter]) {
            $item = $path.'/{'.$parameter.'}';

            Route::get($path, [$controller, 'index']);

            Route::get($item, [$controller, 'show'])
                ->whereNumber($parameter);

            Route::post($path, [$controller, 'store']);

            Route::put($item, [$controller, 'update'])
                ->whereNumber($parameter);

            Route::delete($item, [$controller, 'destroy'])
                ->whereNumber($parameter);
        }

        Route::prefix('tours/{id}/moderation')
            ->where(['id' => '[0-9]+'])
            ->group(function () {

                Route::get('/', [
                    TourModerationApiController::class, 'index',
                ]);

                Route::post('/', [
                    TourModerationApiController::class, 'store',
                ]);

                Route::get('/{recordId}', [
                    TourModerationApiController::class, 'show',
                ])->whereNumber('recordId');

                Route::put('/{recordId}', [
                    TourModerationApiController::class, 'update',
                ])->whereNumber('recordId');

                Route::delete('/{recordId}', [
                    TourModerationApiController::class, 'destroy',
                ])->whereNumber('recordId');
            });
    });
});
