<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ItineraryDay;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_dictionary_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $this->postJson('/api/v1/categories', ['name' => 'Екскурсійні тури'])
            ->assertCreated();

        $this->assertDatabaseHas('tour_categories', ['name' => 'Екскурсійні тури']);
    }

    public function test_manager_can_read_but_cannot_create_dictionary_record(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        Sanctum::actingAs($manager);

        $this->getJson('/api/v1/categories')->assertOk();
        $this->postJson('/api/v1/categories', ['name' => 'Forbidden category'])
            ->assertForbidden();
    }

    public function test_admin_can_access_web_dictionaries(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get('/categories/create')->assertOk();
        $this->get('/destinations/create')->assertOk();
        $this->get('/hotels/create')->assertOk();
    }

    public function test_customer_can_read_only_published_tour_details(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $customer = User::factory()->create(['role' => 'customer']);
        $published = Tour::factory()->create(['manager_id' => $manager->id, 'status' => 'published']);
        $draft = Tour::factory()->create(['manager_id' => $manager->id, 'status' => 'draft']);
        $departure = $this->departure($published);
        $hiddenDeparture = $this->departure($draft);
        $day = ItineraryDay::create([
            'tour_id' => $published->id,
            'day_number' => 1,
            'title' => 'First day',
            'activities' => 'Sightseeing',
        ]);
        $hiddenDay = ItineraryDay::create([
            'tour_id' => $draft->id,
            'day_number' => 1,
            'title' => 'Hidden day',
            'activities' => 'Sightseeing',
        ]);

        Sanctum::actingAs($customer);

        $this->getJson('/api/v1/departures')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/v1/departures/{$departure->id}")->assertOk();
        $this->getJson("/api/v1/departures/{$hiddenDeparture->id}")->assertForbidden();
        $this->deleteJson("/api/v1/departures/{$departure->id}")->assertForbidden();
        $this->getJson('/api/v1/itinerary')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/v1/itinerary/{$day->id}")->assertOk();
        $this->getJson("/api/v1/itinerary/{$hiddenDay->id}")->assertForbidden();
    }

    public function test_customer_can_manage_only_own_travelers(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $tour = Tour::factory()->create(['manager_id' => $manager->id, 'status' => 'published']);
        $departure = $this->departure($tour);
        $ownBooking = $this->booking($customer, $departure, 'OWN-001');
        $otherBooking = $this->booking($other, $departure, 'OTHER-001');
        $payload = [
            'booking_id' => $ownBooking->id,
            'first_name' => 'Test',
            'last_name' => 'Traveler',
            'birth_date' => '2000-01-01',
        ];
        $otherTraveler = Traveler::create(array_replace($payload, ['booking_id' => $otherBooking->id]));

        Sanctum::actingAs($customer);

        $response = $this->postJson('/api/v1/travelers', $payload)->assertCreated();
        $ownId = $response->json('data.id');
        $this->getJson('/api/v1/travelers')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/v1/travelers/{$otherTraveler->id}")->assertForbidden();
        $this->deleteJson("/api/v1/travelers/{$otherTraveler->id}")->assertForbidden();
        $this->postJson('/api/v1/travelers', array_replace($payload, ['booking_id' => $otherBooking->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('booking_id');
        $this->putJson("/api/v1/travelers/{$ownId}", array_replace($payload, ['booking_id' => $otherBooking->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('booking_id');
        $this->putJson("/api/v1/travelers/{$ownId}", array_replace($payload, ['first_name' => 'Updated']))
            ->assertOk()->assertJsonPath('data.first_name', 'Updated');
        $this->deleteJson("/api/v1/travelers/{$ownId}")->assertNoContent();
        $this->assertDatabaseHas('travelers', ['id' => $otherTraveler->id]);
    }

    public function test_tour_api_filters_by_price(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $cheap = Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
            'base_price' => '500.00',
        ]);
        Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
            'base_price' => '5000.00',
        ]);
        Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'draft',
            'base_price' => '500.00',
        ]);

        $this->getJson('/api/v1/tours?max_price=1000')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $cheap->id);
        $this->getJson('/api/v1/tours?max_price=-1')
            ->assertUnprocessable()->assertJsonValidationErrors('max_price');
    }

    private function departure(Tour $tour): TourDeparture
    {
        return TourDeparture::create([
            'tour_id' => $tour->id,
            'departure_date' => now()->addMonth()->toDateString(),
            'capacity' => 20,
            'available_places' => 10,
            'price' => '1000.00',
            'status' => 'scheduled',
        ]);
    }

    private function booking(User $customer, TourDeparture $departure, string $code): Booking
    {
        return Booking::create([
            'user_id' => $customer->id,
            'tour_departure_id' => $departure->id,
            'booking_code' => $code,
            'group_size' => 1,
            'total_amount' => '1000.00',
            'status' => 'pending',
        ]);
    }
}
