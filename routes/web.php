<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ItineraryDayController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TourCategoryController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TourDepartureController;
use App\Http\Controllers\TourModerationController;
use App\Http\Controllers\TourSearchController;
use App\Http\Controllers\TravelerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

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

Route::get('/health', [HealthController::class, 'index'])
    ->name('health');

Route::prefix('tours')->name('tours.')->group(function () {

    Route::get('/search', [TourSearchController::class, 'search'])
        ->name('search');

    Route::get('/', [TourController::class, 'index'])
        ->name('index');

    Route::middleware(['auth', 'tour.manager'])->group(function () {

        Route::get('/create', [TourController::class, 'create'])
            ->name('create');

        Route::post('/', [TourController::class, 'store'])
            ->name('store');

        Route::get('/{id}/edit', [TourController::class, 'edit'])
            ->whereNumber('id')
            ->name('edit');

        Route::put('/{id}', [TourController::class, 'update'])
            ->whereNumber('id')
            ->name('update');

        Route::delete('/{id}', [TourController::class, 'destroy'])
            ->whereNumber('id')
            ->name('destroy');
    });

    Route::middleware('auth')->group(function () {

        Route::get('/{id}/moderation', [TourModerationController::class, 'index'])
            ->whereNumber('id')
            ->name('moderation.index');

        Route::get('/{id}/moderation/create', [TourModerationController::class, 'create'])
            ->whereNumber('id')
            ->name('moderation.create');

        Route::post('/{id}/moderation', [TourModerationController::class, 'store'])
            ->whereNumber('id')
            ->name('moderation.store');

        Route::get('/{id}/moderation/{recordId}/edit', [TourModerationController::class, 'edit'])
            ->whereNumber(['id', 'recordId'])
            ->name('moderation.edit');

        Route::put('/{id}/moderation/{recordId}', [TourModerationController::class, 'update'])
            ->whereNumber(['id', 'recordId'])
            ->name('moderation.update');

        Route::delete('/{id}/moderation/{recordId}', [TourModerationController::class, 'destroy'])
            ->whereNumber(['id', 'recordId'])
            ->name('moderation.destroy');
    });

    Route::get('/{id}', [TourController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::prefix('bookings')->name('bookings.')->middleware('auth')->group(function () {

    Route::get('/', [BookingController::class, 'index'])
        ->name('index');

    Route::get('/create', [BookingController::class, 'create'])
        ->name('create');

    Route::post('/', [BookingController::class, 'store'])
        ->name('store');

    Route::get('/{id}/edit', [BookingController::class, 'edit'])
        ->whereNumber('id')
        ->name('edit');

    Route::put('/{id}', [BookingController::class, 'update'])
        ->whereNumber('id')
        ->name('update');

    Route::delete('/{id}', [BookingController::class, 'destroy'])
        ->whereNumber('id')
        ->name('destroy');

    Route::get('/{id}', [BookingController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::middleware(['auth', 'tour.manager'])->group(function () {

    Route::resource('departures', TourDepartureController::class)
        ->except(['show']);

    Route::resource('itinerary', ItineraryDayController::class)
        ->parameters(['itinerary' => 'day'])
        ->except(['show']);

    Route::resource('payments', PaymentController::class)
        ->except(['show']);
});

Route::resource('users', UserController::class)
    ->middleware('auth')
    ->except(['show']);

// Довідники та учасники: доступ визначають відповідні Policies.
Route::middleware('auth')->group(function () {
    Route::resource('categories', TourCategoryController::class)->except(['show']);
    Route::resource('destinations', DestinationController::class)->except(['show']);
    Route::resource('hotels', HotelController::class)->except(['show']);
    Route::resource('travelers', TravelerController::class)->except(['show']);
});
