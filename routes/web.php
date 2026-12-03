<?php

declare(strict_types=1);

use App\Http\Controllers\HealthController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\DestinationController;
use App\Http\Controllers\Web\HotelController;
use App\Http\Controllers\Web\ItineraryDayController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\SentryTestController;
use App\Http\Controllers\Web\TourCategoryController;
use App\Http\Controllers\Web\TourController;
use App\Http\Controllers\Web\TourDepartureController;
use App\Http\Controllers\Web\TourModerationController;
use App\Http\Controllers\Web\TourSearchController;
use App\Http\Controllers\Web\TravelerController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::pattern('tour', '[0-9]+');
Route::pattern('booking', '[0-9]+');
Route::pattern('moderationRecord', '[0-9]+');

Route::view('/', 'home')->name('home');

Route::get('/health', HealthController::class)
    ->name('health');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/tours/search', [TourSearchController::class, 'search'])
    ->name('tours.search');

Route::middleware(['auth', 'tour.manager'])->group(function () {
    Route::resource('tours', TourController::class)
        ->except(['index', 'show']);

    Route::resource('departures', TourDepartureController::class)
        ->except(['show']);

    Route::resource('itinerary', ItineraryDayController::class)
        ->parameters(['itinerary' => 'day'])
        ->except(['show']);

    Route::resource('payments', PaymentController::class)
        ->except(['show']);
});

Route::resource('tours', TourController::class)
    ->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    Route::resource('bookings', BookingController::class);

    Route::resource('categories', TourCategoryController::class)
        ->except(['show']);

    Route::resource('destinations', DestinationController::class)
        ->except(['show']);

    Route::resource('hotels', HotelController::class)
        ->except(['show']);

    Route::resource('travelers', TravelerController::class)
        ->except(['show']);

    Route::resource('users', UserController::class)
        ->except(['show']);

    Route::scopeBindings()->group(function () {
        Route::resource('tours.moderation', TourModerationController::class)
            ->parameters(['moderation' => 'moderationRecord'])
            ->except(['show']);
    });
});

Route::get('/sentry-test', SentryTestController::class)
    ->middleware(['auth', 'throttle:2,1'])
    ->name('sentry.test');
