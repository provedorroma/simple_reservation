<?php

namespace App\Reservation\Domain\Entity;

use App\Reservation\Domain\Enum\ReservationStatus;
use App\Reservation\Domain\Exception\CheckInInThePast;
use App\Reservation\Domain\Exception\InvalidStatusTransition;
use App\Reservation\Domain\Exception\ReservationIsCancelled;
use App\Reservation\Domain\ValueObject\CustomerName;
use App\Reservation\Domain\ValueObject\Email;
use App\Reservation\Domain\ValueObject\RoomNumber;
use App\Reservation\Domain\ValueObject\StayPeriod;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    private function __construct(
        #[ORM\Embedded(columnPrefix: false)]
        private CustomerName $customerName,

        #[ORM\Embedded(columnPrefix: false)]
        private Email $email,

        #[ORM\Embedded(columnPrefix: false)]
        private StayPeriod $stayPeriod,

        #[ORM\Column(length: 30, enumType: ReservationStatus::class)]
        private ReservationStatus $status,

        #[ORM\Embedded(columnPrefix: false)]
        private RoomNumber $roomNumber,

        #[ORM\Column]
        private \DateTimeImmutable $createdAt,
    ) {
    }

    public static function book(
        CustomerName $customerName,
        Email $email,
        StayPeriod $stayPeriod,
        RoomNumber $roomNumber,
        \DateTimeImmutable $now,
    ): self {
        self::assertCheckInNotInThePast($stayPeriod->checkIn(), $now);

        return new self($customerName, $email, $stayPeriod, ReservationStatus::Pending, $roomNumber, $now);
    }

    public function changeDetails(CustomerName $customerName, Email $email): void
    {
        $this->assertNotCancelled();

        $this->customerName = $customerName;
        $this->email = $email;
    }

    public function changeStayPeriod(StayPeriod $stayPeriod, \DateTimeImmutable $now): void
    {
        $this->assertNotCancelled();
        // Only a new check-in must not be in the past: a current guest can still extend the check-out.
        if ($stayPeriod->checkIn() != $this->stayPeriod->checkIn()) {
            self::assertCheckInNotInThePast($stayPeriod->checkIn(), $now);
        }

        $this->stayPeriod = $stayPeriod;
    }

    public function confirm(): void
    {
        $this->transitionTo(ReservationStatus::Confirmed);
    }

    public function cancel(): void
    {
        $this->transitionTo(ReservationStatus::Cancelled);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function customerName(): CustomerName
    {
        return $this->customerName;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function stayPeriod(): StayPeriod
    {
        return $this->stayPeriod;
    }

    public function roomNumber(): RoomNumber
    {
        return $this->roomNumber;
    }

    public function status(): ReservationStatus
    {
        return $this->status;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function transitionTo(ReservationStatus $to): void
    {
        if (!$this->status->canTransitionTo($to)) {
            throw InvalidStatusTransition::from($this->status, $to);
        }

        $this->status = $to;
    }

    private function assertNotCancelled(): void
    {
        if (ReservationStatus::Cancelled === $this->status) {
            throw ReservationIsCancelled::cannotChange($this->id);
        }
    }

    private static function assertCheckInNotInThePast(\DateTimeImmutable $checkIn, \DateTimeImmutable $now): void
    {
        // Compare day with day: a check-in today is allowed even if "now" is later in the day.
        if ($checkIn < StayPeriod::toDay($now)) {
            throw CheckInInThePast::create($checkIn);
        }
    }
}
