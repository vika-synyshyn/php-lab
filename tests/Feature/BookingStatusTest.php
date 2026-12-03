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

class BookingStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    private User $customer;

    private Booking $booking;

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

        $this->booking = app(BookingService::class)->create([
            'user_id' => $this->customer->id,
            'tour_departure_id' => $this->departure->id,
            'booking_code' => 'STATUS-001',
            'group_size' => 4,
        ], $this->customer);

        Sanctum::actingAs($this->manager);
    }

    public function test_manager_can_confirm_and_complete_booking(): void
    {
        $this->putJson(
            $this->bookingUrl(),
            $this->data('confirmed')
        )->assertOk()
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertSame(
            16,
            $this->departure->fresh()->available_places
        );

        $this->putJson(
            $this->bookingUrl(),
            $this->data('completed')
        )->assertOk()
            ->assertJsonPath('data.status', 'completed');

        $this->assertSame(
            16,
            $this->departure->fresh()->available_places
        );

        $this->deleteJson($this->bookingUrl())
            ->assertStatus(409);
    }

    public function test_cancellation_releases_places_only_once(): void
    {
        $this->putJson(
            $this->bookingUrl(),
            $this->data('cancelled')
        )->assertOk();

        $this->assertSame(
            20,
            $this->departure->fresh()->available_places
        );

        $this->putJson(
            $this->bookingUrl(),
            $this->data('cancelled')
        )->assertOk();

        $this->assertSame(
            20,
            $this->departure->fresh()->available_places
        );

        $this->deleteJson($this->bookingUrl())
            ->assertNoContent();

        $this->assertSame(
            20,
            $this->departure->fresh()->available_places
        );
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $this->putJson(
            $this->bookingUrl(),
            $this->data('completed')
        )->assertUnprocessable()
            ->assertJsonValidationErrors('status');

        $this->assertSame(
            'pending',
            $this->booking->fresh()->status
        );

        $this->assertSame(
            16,
            $this->departure->fresh()->available_places
        );
    }

    public function test_customer_cannot_change_booking_status(): void
    {
        Sanctum::actingAs($this->customer);

        $this->putJson(
            $this->bookingUrl(),
            $this->data('confirmed')
        )->assertForbidden();

        $this->assertSame(
            'pending',
            $this->booking->fresh()->status
        );
    }

    private function bookingUrl(): string
    {
        return '/api/v1/bookings/'.$this->booking->id;
    }

    private function data(string $status): array
    {
        return [
            'user_id' => $this->customer->id,
            'tour_departure_id' => $this->departure->id,
            'booking_code' => $this->booking->booking_code,
            'group_size' => 4,
            'status' => $status,
        ];
    }
}
