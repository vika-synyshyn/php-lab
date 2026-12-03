<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\BookingService;
use PHPUnit\Framework\TestCase;

class BookingServiceTest extends TestCase
{
    public function test_calculates_booking_total(): void
    {
        $service = new BookingService;

        $this->assertSame(
            '3751.50',
            $service->calculateTotal('1250.50', 3)
        );
    }

    public function test_calculates_total_for_one_traveler(): void
    {
        $service = new BookingService;

        $this->assertSame(
            '999.99',
            $service->calculateTotal('999.99', 1)
        );
    }

    public function test_calculates_total_without_rounding_errors(): void
    {
        $service = new BookingService;

        $this->assertSame(
            '0.30',
            $service->calculateTotal('0.10', 3)
        );
    }

    public function test_calculates_maximum_allowed_total(): void
    {
        $service = new BookingService;

        $this->assertSame(
            '99999999.99',
            $service->calculateTotal('99999999.99', 1)
        );
    }
}
