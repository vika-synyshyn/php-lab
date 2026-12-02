<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EntityValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_hotel_rejects_invalid_stars(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $destination = Destination::factory()->create();

        $this->actingAs($admin)->from('/hotels/create')->post('/hotels', [
            'name' => 'Test hotel',
            'stars' => 6,
            'address' => 'Test address',
            'destination_id' => $destination->id,
        ])->assertRedirect('/hotels/create')->assertSessionHasErrors('stars');

        $this->assertDatabaseCount('hotels', 0);
    }

    public function test_departure_rejects_invalid_values(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $tour = Tour::factory()->create(['manager_id' => $manager->id]);

        $this->actingAs($manager)->from('/departures/create')->post('/departures', [
            'tour_id' => $tour->id,
            'departure_date' => '2026-02-30',
            'capacity' => 10,
            'available_places' => 11,
            'price' => '50.123',
            'status' => 'unknown',
        ])->assertRedirect('/departures/create')
            ->assertSessionHasErrors(['departure_date', 'available_places', 'price', 'status']);

        $this->assertDatabaseCount('tour_departures', 0);
    }

    public function test_itinerary_rejects_day_outside_tour_duration(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
            'duration_days' => 3,
        ]);

        $this->actingAs($manager)->from('/itinerary/create')->post('/itinerary', [
            'tour_id' => $tour->id,
            'day_number' => 4,
            'title' => 'Test day',
            'activities' => 'Test activities',
        ])->assertRedirect('/itinerary/create')->assertSessionHasErrors('day_number');

        $this->assertDatabaseCount('itinerary_days', 0);
    }

    public function test_booking_rejects_excessive_group_size(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $departure = $this->departure();

        $this->actingAs($customer)->from('/bookings/create')->post('/bookings', [
            'tour_departure_id' => $departure->id,
            'booking_code' => 'TEST-001',
            'group_size' => 11,
        ])->assertRedirect('/bookings/create')->assertSessionHasErrors('group_size');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_paid_payment_requires_payment_date(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $customer = User::factory()->create(['role' => 'customer']);
        $departure = $this->departure();
        $booking = Booking::create([
            'user_id' => $customer->id,
            'tour_departure_id' => $departure->id,
            'booking_code' => 'PAY-001',
            'group_size' => 1,
            'total_amount' => '1000.00',
            'status' => 'pending',
        ]);

        $this->actingAs($manager)->from('/payments/create')->post('/payments', [
            'booking_id' => $booking->id,
            'amount' => '1000.00',
            'method' => 'cash',
            'status' => 'paid',
            'paid_at' => null,
        ])->assertRedirect('/payments/create')->assertSessionHasErrors('paid_at');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_registration_cannot_assign_admin_role(): void
    {
        $this->post('/register', [
            'full_name' => 'Test customer',
            'email' => 'validation@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ])->assertRedirect(route('tours.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'validation@example.test',
            'role' => 'customer',
        ]);
    }

    private function departure(): TourDeparture
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
        ]);

        return TourDeparture::create([
            'tour_id' => $tour->id,
            'departure_date' => now()->addMonth()->toDateString(),
            'capacity' => 20,
            'available_places' => 10,
            'price' => '1000.00',
            'status' => 'scheduled',
        ]);
    }
}
