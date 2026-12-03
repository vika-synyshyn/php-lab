<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\ItineraryDay;
use App\Models\Payment;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourDeparture;
use App\Models\TourModerationRecord;
use App\Models\Traveler;
use App\Models\User;
use App\Policies\AdminPolicy;
use App\Policies\BookingPolicy;
use App\Policies\DictionaryPolicy;
use App\Policies\ManagerPolicy;
use App\Policies\TourDetailsPolicy;
use App\Policies\TourPolicy;
use App\Policies\TravelerPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Tour::class, TourPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(TourCategory::class, DictionaryPolicy::class);
        Gate::policy(Destination::class, DictionaryPolicy::class);
        Gate::policy(Hotel::class, DictionaryPolicy::class);
        Gate::policy(TourDeparture::class, TourDetailsPolicy::class);
        Gate::policy(ItineraryDay::class, TourDetailsPolicy::class);
        Gate::policy(Traveler::class, TravelerPolicy::class);
        Gate::policy(Payment::class, ManagerPolicy::class);
        Gate::policy(User::class, AdminPolicy::class);
        Gate::policy(TourModerationRecord::class, AdminPolicy::class);
    }
}
