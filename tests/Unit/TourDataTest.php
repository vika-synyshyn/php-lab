<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\DTO\TourData;
use PHPUnit\Framework\TestCase;

class TourDataTest extends TestCase
{
    public function test_converts_validated_values_to_typed_data(): void
    {
        $data = TourData::fromArray($this->data() + [
            'hotel_ids' => ['3', '4'],
            'description' => 'Test description',
        ]);

        $this->assertSame(1, $data->categoryId);
        $this->assertSame(2, $data->destinationId);
        $this->assertSame(7, $data->durationDays);
        $this->assertSame('1250.50', $data->basePrice);
        $this->assertSame([3, 4], $data->hotelIds);
        $this->assertSame('Test description', $data->attributes()['description']);
        $this->assertArrayNotHasKey('hotel_ids', $data->attributes());
    }

    public function test_distinguishes_omitted_and_explicitly_empty_fields(): void
    {
        $omitted = TourData::fromArray($this->data());
        $empty = TourData::fromArray($this->data() + [
            'hotel_ids' => [],
            'description' => null,
        ]);

        $this->assertNull($omitted->hotelIds);
        $this->assertArrayNotHasKey('description', $omitted->attributes());
        $this->assertSame([], $empty->hotelIds);
        $this->assertArrayHasKey('description', $empty->attributes());
        $this->assertNull($empty->attributes()['description']);
    }

    private function data(): array
    {
        return [
            'title' => 'Test tour',
            'category_id' => '1',
            'destination_id' => '2',
            'duration_days' => '7',
            'base_price' => '1250.50',
        ];
    }
}
