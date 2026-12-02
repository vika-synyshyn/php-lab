<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_tour_via_api(): void
    {
        $this->postJson('/api/v1/tours', [])
            ->assertUnauthorized();
    }

    public function test_manager_cannot_update_another_managers_tour_via_api(): void
    {
        $owner = User::factory()->create([
            'role' => 'manager',
        ]);

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $owner->id,
        ]);

        Sanctum::actingAs($manager);

        $this->putJson("/api/v1/tours/{$tour->id}", [
            'title' => 'Unauthorized update',
        ])->assertForbidden();

        $this->assertDatabaseHas('tours', [
            'id' => $tour->id,
            'title' => $tour->title,
            'manager_id' => $owner->id,
        ]);
    }

    public function test_manager_cannot_delete_another_managers_tour_via_api(): void
    {
        $owner = User::factory()->create([
            'role' => 'manager',
        ]);

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $owner->id,
        ]);

        Sanctum::actingAs($manager);

        $this->deleteJson("/api/v1/tours/{$tour->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('tours', [
            'id' => $tour->id,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tours/create')
            ->assertRedirect(route('login'));
    }

    public function test_manager_cannot_edit_another_managers_tour_via_web(): void
    {
        $owner = User::factory()->create([
            'role' => 'manager',
        ]);

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $owner->id,
        ]);

        $this->actingAs($manager)
            ->get("/tours/{$tour->id}/edit")
            ->assertForbidden();
    }

    public function test_owner_can_update_tour_via_api(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
        ]);

        Sanctum::actingAs($manager);

        $this->putJson("/api/v1/tours/{$tour->id}", [
            'title' => 'Updated Tour',
            'description' => 'Updated description',
            'category_id' => $tour->category_id,
            'destination_id' => $tour->destination_id,
            'duration_days' => 7,
            'base_price' => 15000.50,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Tour')
            ->assertJsonPath('data.owner_id', $manager->id);

        $this->assertDatabaseHas('tours', [
            'id' => $tour->id,
            'title' => 'Updated Tour',
            'manager_id' => $manager->id,
        ]);
    }

    public function test_owner_can_delete_tour_via_api(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
        ]);

        Sanctum::actingAs($manager);

        $this->deleteJson("/api/v1/tours/{$tour->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('tours', [
            'id' => $tour->id,
        ]);
    }

    public function test_login_issues_token_and_logout_revokes_it(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
            'password' => 'Password123!',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $manager->email,
            'password' => 'Password123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'user',
                'token',
            ]);

        $token = $response->json('token');

        $this->assertNotEmpty($token);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            1
        );

        $this->postJson('/api/v1/logout', [], [
            'Authorization' => 'Bearer '.$token,
        ])->assertSuccessful();

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    public function test_owner_cannot_delete_tour_with_bookings_via_api(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
        ]);
        $booking = $this->createBookingForTour($tour);

        Sanctum::actingAs($manager);

        $this->deleteJson("/api/v1/tours/{$tour->id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('tours', ['id' => $tour->id]);
        $this->assertDatabaseHas('tour_departures', ['id' => $booking->tour_departure_id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_owner_cannot_delete_tour_with_bookings_via_web(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
        ]);
        $booking = $this->createBookingForTour($tour);

        $this->actingAs($manager)
            ->delete(route('tours.destroy', $tour->id))
            ->assertRedirect(route('tours.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tours', ['id' => $tour->id]);
        $this->assertDatabaseHas('tour_departures', ['id' => $booking->tour_departure_id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    private function createBookingForTour(Tour $tour): Booking
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $departure = TourDeparture::create([
            'tour_id' => $tour->id,
            'departure_date' => now()->addMonth()->toDateString(),
            'capacity' => 20,
            'available_places' => 19,
            'price' => '1000.00',
            'status' => 'scheduled',
        ]);

        return Booking::create([
            'user_id' => $customer->id,
            'tour_departure_id' => $departure->id,
            'booking_code' => 'DELETE-TEST-001',
            'group_size' => 1,
            'total_amount' => '1000.00',
            'status' => 'pending',
        ]);
    }
}
