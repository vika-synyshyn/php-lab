<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\BookingService;
use InvalidArgumentException;
use OverflowException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BookingServiceTest extends TestCase
{
    public function test_calculates_booking_total(): void
    {
        $this->assertSame(
            '3751.50',
            (new BookingService)->calculateTotal('1250.50', 3)
        );
    }

    public function test_calculates_total_for_one_traveler(): void
    {
        $this->assertSame(
            '999.99',
            (new BookingService)->calculateTotal('999.99', 1)
        );
    }

    public function test_calculates_total_without_rounding_errors(): void
    {
        $this->assertSame(
            '0.30',
            (new BookingService)->calculateTotal('0.10', 3)
        );
    }

    public function test_calculates_maximum_allowed_total(): void
    {
        $this->assertSame(
            '99999999.99',
            (new BookingService)->calculateTotal('99999999.99', 1)
        );
    }

    public function test_accepts_different_decimal_formats(): void
    {
        $service = new BookingService;

        $this->assertSame('3751.50', $service->calculateTotal('1250.5', 3));
        $this->assertSame('3750.00', $service->calculateTotal('1250', 3));
        $this->assertSame('0.30', $service->calculateTotal('0.1', 3));
        $this->assertSame('0.00', $service->calculateTotal('0', 3));
    }

    #[DataProvider('invalidPrices')]
    public function test_rejects_invalid_price(string $price): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new BookingService)->calculateTotal($price, 3);
    }

    public static function invalidPrices(): array
    {
        return [
            'negative' => ['-1.00'],
            'text' => ['abc'],
            'excessive precision' => ['1.234'],
            'empty' => [''],
        ];
    }

    public function test_rejects_zero_group_size(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new BookingService)->calculateTotal('100.00', 0);
    }

    public function test_rejects_total_overflow(): void
    {
        $this->expectException(OverflowException::class);

        (new BookingService)->calculateTotal('99999999.99', 2);
    }

    public function test_rejects_excessively_large_price(): void
    {
        $this->expectException(OverflowException::class);

        (new BookingService)->calculateTotal(
            '9999999999999999999999',
            1
        );
    }
}
