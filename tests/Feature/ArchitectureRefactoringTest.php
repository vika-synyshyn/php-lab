<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\DTO\TourData;
use App\Jobs\SendTourCreatedNotificationJob;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourDeparture;
use App\Models\TourModerationRecord;
use App\Models\User;
use App\Services\TourService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArchitectureRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_and_api_use_same_tour_service(): void
    {
        Queue::fake();

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $category = TourCategory::factory()->create();
        $destination = Destination::factory()->create();

        $hotels = Hotel::factory()->count(2)->create([
            'destination_id' => $destination->id,
        ]);

        $data = [
            'title' => 'Tour through Web',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'duration_days' => 7,
            'base_price' => '15000.50',
            'hotel_ids' => $hotels->pluck('id')->all(),
        ];

        $this->actingAs($manager)
            ->post('/tours', $data)
            ->assertRedirect(route('tours.index'))
            ->assertSessionHas('success');

        $data['title'] = 'Tour through API';

        Sanctum::actingAs($manager);

        $this->postJson('/api/v1/tours', $data)
            ->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.owner_id', $manager->id)
            ->assertJsonCount(2, 'data.hotels');

        $this->assertDatabaseCount('tours', 2);
        $this->assertDatabaseCount('tour_hotels', 4);

        $webTour = Tour::where('title', 'Tour through Web')
            ->firstOrFail();

        $apiTour = Tour::where('title', 'Tour through API')
            ->firstOrFail();

        foreach ([
            'manager_id',
            'category_id',
            'destination_id',
            'duration_days',
            'base_price',
            'status',
        ] as $attribute) {
            $this->assertSame(
                $webTour->{$attribute},
                $apiTour->{$attribute}
            );
        }

        $this->assertSame(
            $webTour->hotels()->pluck('hotels.id')->sort()->values()->all(),
            $apiTour->hotels()->pluck('hotels.id')->sort()->values()->all()
        );

        Queue::assertPushed(
            SendTourCreatedNotificationJob::class,
            2
        );

        Queue::assertPushed(
            SendTourCreatedNotificationJob::class,
            fn ($job) => $job->tourId === $apiTour->id
                && $job->afterCommit === true
        );
    }

    public function test_tour_transaction_rolls_back_on_invalid_hotel(): void
    {
        Queue::fake();

        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $category = TourCategory::factory()->create();
        $destination = Destination::factory()->create();

        $service = app(TourService::class);

        try {
            $service->create(TourData::fromArray([
                'title' => 'Transaction test',
                'category_id' => $category->id,
                'destination_id' => $destination->id,
                'duration_days' => 5,
                'base_price' => '1000.00',
                'hotel_ids' => [999999],
            ]), $manager);

            $this->fail('Expected a database exception.');
        } catch (QueryException) {
            $this->assertDatabaseCount('tours', 0);
            $this->assertDatabaseCount('tour_hotels', 0);

            Queue::assertNothingPushed();
        }
    }

    public function test_booking_reserves_and_releases_places(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $tour = Tour::factory()->create([
            'manager_id' => $manager->id,
            'status' => 'published',
        ]);

        $departure = TourDeparture::create([
            'tour_id' => $tour->id,
            'departure_date' => now()->addMonth()->toDateString(),
            'capacity' => 20,
            'available_places' => 20,
            'price' => '1250.50',
            'status' => 'scheduled',
        ]);

        $data = [
            'tour_departure_id' => $departure->id,
            'booking_code' => 'REF-001',
            'group_size' => 4,
        ];

        $this->actingAs($customer)
            ->post('/bookings', $data)
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');

        $booking = Booking::where('booking_code', 'REF-001')
            ->firstOrFail();

        $this->assertSame(
            16,
            $departure->fresh()->available_places
        );

        $this->assertSame('5002.00', $booking->total_amount);

        Sanctum::actingAs($customer);

        $this->postJson('/api/v1/bookings', [
            'tour_departure_id' => $departure->id,
            'booking_code' => 'REF-002',
            'group_size' => 17,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('group_size');

        $this->assertDatabaseCount('bookings', 1);

        $this->assertSame(
            16,
            $departure->fresh()->available_places
        );

        Sanctum::actingAs($manager);

        $this->putJson("/api/v1/bookings/{$booking->id}", [
            'user_id' => $customer->id,
            'tour_departure_id' => $departure->id,
            'booking_code' => 'REF-001',
            'group_size' => 6,
        ])->assertOk();

        $this->assertSame(
            14,
            $departure->fresh()->available_places
        );

        $this->assertSame(
            '7503.00',
            $booking->fresh()->total_amount
        );

        $this->deleteJson("/api/v1/bookings/{$booking->id}")
            ->assertNoContent();

        $this->assertDatabaseCount('bookings', 0);

        $this->assertSame(
            20,
            $departure->fresh()->available_places
        );
    }

    public function test_moderation_record_is_scoped_to_tour(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $firstTour = Tour::factory()->create();
        $secondTour = Tour::factory()->create();

        $record = TourModerationRecord::create([
            'tour_id' => $secondTour->id,
            'moderator_id' => $admin->id,
            'decision' => 'approved',
        ]);

        Sanctum::actingAs($admin);

        $this->getJson(
            "/api/v1/tours/{$secondTour->id}/moderation/{$record->id}"
        )->assertOk();

        $this->getJson(
            "/api/v1/tours/{$firstTour->id}/moderation/{$record->id}"
        )->assertNotFound();
    }
}
