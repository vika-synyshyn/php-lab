<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\TourDeparture;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TravelerCapacityTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    private User $customer;

    private TourDeparture $departure;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $this->manager->id,
            'status' => 'published',
        ]);

        $this->departure = TourDeparture::create([
            'tour_id' => $tour->id,
            'departure_date' => now()->addMonth()->toDateString(),
            'capacity' => 20,
            'available_places' => 20,
            'price' => '1000.00',
            'status' => 'scheduled',
        ]);
    }

    public function test_cannot_add_more_travelers_than_reserved(): void
    {
        $booking = $this->createBooking('CAP-001', 1);

        Sanctum::actingAs($this->customer);

        $response = $this->postJson(
            '/api/v1/travelers',
            $this->travelerData($booking)
        )->assertCreated();

        $travelerId = $response->json('data.id');

        $this->postJson(
            '/api/v1/travelers',
            $this->travelerData($booking)
        )->assertUnprocessable()
            ->assertJsonValidationErrors('booking_id');

        $this->putJson(
            "/api/v1/travelers/{$travelerId}",
            array_replace(
                $this->travelerData($booking),
                ['first_name' => 'Updated']
            )
        )->assertOk()
            ->assertJsonPath('data.first_name', 'Updated');

        $this->assertDatabaseCount('travelers', 1);
    }

    public function test_cannot_move_traveler_to_full_booking(): void
    {
        $first = $this->createBooking('CAP-002', 1);
        $second = $this->createBooking('CAP-003', 1);

        Sanctum::actingAs($this->customer);

        $travelerId = $this->postJson(
            '/api/v1/travelers',
            $this->travelerData($first)
        )->assertCreated()->json('data.id');

        $this->postJson(
            '/api/v1/travelers',
            $this->travelerData($second)
        )->assertCreated();

        $this->putJson(
            "/api/v1/travelers/{$travelerId}",
            $this->travelerData($second)
        )->assertUnprocessable()
            ->assertJsonValidationErrors('booking_id');

        $this->assertDatabaseHas('travelers', [
            'id' => $travelerId,
            'booking_id' => $first->id,
        ]);
    }

    public function test_cannot_reduce_booking_below_traveler_count(): void
    {
        $booking = $this->createBooking('CAP-004', 2);

        Sanctum::actingAs($this->customer);

        $this->postJson(
            '/api/v1/travelers',
            $this->travelerData($booking)
        )->assertCreated();

        $this->postJson(
            '/api/v1/travelers',
            array_replace(
                $this->travelerData($booking),
                ['first_name' => 'Second']
            )
        )->assertCreated();

        Sanctum::actingAs($this->manager);

        $this->putJson("/api/v1/bookings/{$booking->id}", [
            'user_id' => $this->customer->id,
            'tour_departure_id' => $this->departure->id,
            'booking_code' => $booking->booking_code,
            'group_size' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('group_size');

        $this->assertSame(2, $booking->fresh()->group_size);

        $this->assertSame(
            18,
            $this->departure->fresh()->available_places
        );
    }

    private function createBooking(string $code, int $size): Booking
    {
        return app(BookingService::class)->create([
            'user_id' => $this->customer->id,
            'tour_departure_id' => $this->departure->id,
            'booking_code' => $code,
            'group_size' => $size,
        ], $this->customer);
    }

    private function travelerData(Booking $booking): array
    {
        return [
            'booking_id' => $booking->id,
            'first_name' => 'Test',
            'last_name' => 'Traveler',
            'birth_date' => '2000-01-01',
        ];
    }
}
