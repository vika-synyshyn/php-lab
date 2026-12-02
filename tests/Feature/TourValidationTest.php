<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\TourCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_numeric_types_are_rejected(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $category = TourCategory::factory()->create();

        $destination = Destination::factory()->create();

        $response = $this->actingAs($manager)
            ->from('/tours/create')
            ->post('/tours', [
                'title' => 'Тестовий тур',
                'category_id' => $category->id,
                'destination_id' => $destination->id,
                'duration_days' => '2.5',
                'base_price' => '100.123',
            ]);

        $response->assertRedirect('/tours/create');

        $response->assertSessionHasErrors([
            'duration_days',
            'base_price',
        ]);

        $this->assertDatabaseCount('tours', 0);
    }

    public function test_nonexistent_foreign_keys_are_rejected(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $response = $this->actingAs($manager)
            ->from('/tours/create')
            ->post('/tours', [
                'title' => 'Тестовий тур',
                'category_id' => 999999,
                'destination_id' => 999999,
                'duration_days' => 7,
                'base_price' => '15000.50',
            ]);

        $response->assertSessionHasErrors([
            'category_id',
            'destination_id',
        ]);

        $this->assertDatabaseCount('tours', 0);
    }

    public function test_valid_numeric_values_are_accepted(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $category = TourCategory::factory()->create();

        $destination = Destination::factory()->create();

        $response = $this->actingAs($manager)
            ->post('/tours', [
                'title' => 'Коректний тур',
                'category_id' => $category->id,
                'destination_id' => $destination->id,
                'duration_days' => 7,
                'base_price' => '15000.50',
            ]);

        $response->assertRedirect(route('tours.index'));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tours', [
            'title' => 'Коректний тур',
            'manager_id' => $manager->id,
            'duration_days' => 7,
            'base_price' => 15000.50,
            'status' => 'draft',
        ]);
    }
}
