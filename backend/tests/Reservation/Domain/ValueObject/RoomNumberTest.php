<?php

namespace App\Tests\Reservation\Domain\ValueObject;

use App\Reservation\Domain\Exception\InvalidRoomNumber;
use App\Reservation\Domain\ValueObject\RoomNumber;
use PHPUnit\Framework\TestCase;

final class RoomNumberTest extends TestCase
{
    public function testPositiveNumberIsValid(): void
    {
        self::assertSame(101, RoomNumber::fromInt(101)->value());
    }

    public function testZeroIsRejected(): void
    {
        $this->expectException(InvalidRoomNumber::class);

        RoomNumber::fromInt(0);
    }

    public function testNegativeNumberIsRejected(): void
    {
        $this->expectException(InvalidRoomNumber::class);

        RoomNumber::fromInt(-5);
    }
}
