<?php

namespace App\Tests\Reservation\Domain\Entity;

use App\Reservation\Domain\Entity\Reservation;
use App\Reservation\Domain\Enum\ReservationStatus;
use App\Reservation\Domain\Exception\CheckInInThePast;
use App\Reservation\Domain\Exception\InvalidCustomerName;
use App\Reservation\Domain\Exception\InvalidEmail;
use App\Reservation\Domain\Exception\InvalidStatusTransition;
use App\Reservation\Domain\Exception\ReservationIsCancelled;
use App\Reservation\Domain\ValueObject\CustomerName;
use App\Reservation\Domain\ValueObject\Email;
use App\Reservation\Domain\ValueObject\RoomNumber;
use App\Reservation\Domain\ValueObject\StayPeriod;
use PHPUnit\Framework\TestCase;

final class ReservationTest extends TestCase
{
    private \DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->now = new \DateTimeImmutable('2026-10-01 14:00');
    }

    public function testBookedReservationIsPending(): void
    {
        $reservation = $this->book();

        self::assertSame(ReservationStatus::Pending, $reservation->status());
        self::assertSame('Jane Doe', $reservation->customerName()->toString());
        self::assertEquals($this->now, $reservation->createdAt());
    }

    public function testCanBookWithCheckInToday(): void
    {
        $reservation = $this->book($this->period('2026-10-01', '2026-10-03'));

        self::assertSame(2, $reservation->stayPeriod()->nights());
    }

    public function testCannotBookWithCheckInInThePast(): void
    {
        $this->expectException(CheckInInThePast::class);

        $this->book($this->period('2026-09-30', '2026-10-02'));
    }

    public function testChangeStayPeriod(): void
    {
        $reservation = $this->book();

        $reservation->changeStayPeriod($this->period('2026-10-10', '2026-10-15'), $this->now);

        self::assertEquals(new \DateTimeImmutable('2026-10-10'), $reservation->stayPeriod()->checkIn());
        self::assertSame(5, $reservation->stayPeriod()->nights());
    }

    public function testCurrentGuestCanExtendCheckOut(): void
    {
        $reservation = $this->book($this->period('2026-10-01', '2026-10-03'));
        $twoDaysLater = $this->now->modify('+2 days');

        // The check-in is in the past by now, but it isn't being changed.
        $reservation->changeStayPeriod($this->period('2026-10-01', '2026-10-05'), $twoDaysLater);

        self::assertSame(4, $reservation->stayPeriod()->nights());
    }

    public function testCannotMoveCheckInToThePast(): void
    {
        $reservation = $this->book();

        $this->expectException(CheckInInThePast::class);
        $reservation->changeStayPeriod($this->period('2026-09-20', '2026-10-05'), $this->now);
    }

    public function testCancelledStayPeriodCannotBeChanged(): void
    {
        $reservation = $this->book();
        $reservation->cancel();

        $this->expectException(ReservationIsCancelled::class);
        $reservation->changeStayPeriod($this->period('2026-10-10', '2026-10-12'), $this->now);
    }

    public function testChangeDetails(): void
    {
        $reservation = $this->book();

        $reservation->changeDetails(CustomerName::fromString('Jane Smith'), Email::fromString('smith@example.com'));

        self::assertSame('Jane Smith', $reservation->customerName()->toString());
        self::assertSame('smith@example.com', $reservation->email()->toString());
    }

    public function testCancelledDetailsCannotBeChanged(): void
    {
        $reservation = $this->book();
        $reservation->cancel();

        $this->expectException(ReservationIsCancelled::class);
        $reservation->changeDetails(CustomerName::fromString('John'), Email::fromString('john@example.com'));
    }

    public function testPendingCanBeConfirmedThenCancelled(): void
    {
        $reservation = $this->book();

        $reservation->confirm();
        self::assertSame(ReservationStatus::Confirmed, $reservation->status());

        $reservation->cancel();
        self::assertSame(ReservationStatus::Cancelled, $reservation->status());
    }

    public function testConfirmedCannotBeConfirmedAgain(): void
    {
        $reservation = $this->book();
        $reservation->confirm();

        $this->expectException(InvalidStatusTransition::class);
        $reservation->confirm();
    }

    public function testCancelledCannotBeConfirmed(): void
    {
        $reservation = $this->book();
        $reservation->cancel();

        $this->expectException(InvalidStatusTransition::class);
        $reservation->confirm();
    }

    public function testInvalidEmailIsRejected(): void
    {
        $this->expectException(InvalidEmail::class);

        Email::fromString('not-an-email');
    }

    public function testBlankNameIsRejected(): void
    {
        $this->expectException(InvalidCustomerName::class);

        CustomerName::fromString('   ');
    }

    private function book(?StayPeriod $stayPeriod = null): Reservation
    {
        return Reservation::book(
            CustomerName::fromString('Jane Doe'),
            Email::fromString('jane@example.com'),
            $stayPeriod ?? $this->period('2026-10-02', '2026-10-04'),
            RoomNumber::fromInt(101),
            $this->now,
        );
    }

    private function period(string $checkIn, string $checkOut): StayPeriod
    {
        return StayPeriod::fromDates(new \DateTimeImmutable($checkIn), new \DateTimeImmutable($checkOut));
    }
}
