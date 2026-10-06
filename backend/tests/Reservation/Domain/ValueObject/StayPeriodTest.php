<?php

namespace App\Tests\Reservation\Domain\ValueObject;

use App\Reservation\Domain\Exception\InvalidStayPeriod;
use App\Reservation\Domain\ValueObject\StayPeriod;
use PHPUnit\Framework\TestCase;

final class StayPeriodTest extends TestCase
{
    public function testCountsNights(): void
    {
        $period = StayPeriod::fromDates(new \DateTimeImmutable('2026-12-01'), new \DateTimeImmutable('2026-12-04'));

        self::assertSame(3, $period->nights());
    }

    public function testIgnoresTimeOfDay(): void
    {
        $period = StayPeriod::fromDates(new \DateTimeImmutable('2026-12-01 15:00'), new \DateTimeImmutable('2026-12-02 10:00'));

        self::assertEquals(new \DateTimeImmutable('2026-12-01'), $period->checkIn());
        self::assertSame(1, $period->nights());
    }

    public function testCheckOutOnSameDayIsRejected(): void
    {
        $this->expectException(InvalidStayPeriod::class);

        StayPeriod::fromDates(new \DateTimeImmutable('2026-12-01 08:00'), new \DateTimeImmutable('2026-12-01 20:00'));
    }

    public function testCheckOutBeforeCheckInIsRejected(): void
    {
        $this->expectException(InvalidStayPeriod::class);

        StayPeriod::fromDates(new \DateTimeImmutable('2026-12-05'), new \DateTimeImmutable('2026-12-01'));
    }
}
