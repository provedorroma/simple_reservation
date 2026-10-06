<?php

namespace App\Reservation\Domain\ValueObject;

use App\Reservation\Domain\Exception\InvalidStayPeriod;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * A hotel stay: whole days from check-in to check-out, at least one night.
 */
#[ORM\Embeddable]
final readonly class StayPeriod
{
    private function __construct(
        #[ORM\Column(name: 'check_in', type: Types::DATE_IMMUTABLE)]
        private \DateTimeImmutable $checkIn,

        #[ORM\Column(name: 'check_out', type: Types::DATE_IMMUTABLE)]
        private \DateTimeImmutable $checkOut,
    ) {
    }

    public static function fromDates(\DateTimeImmutable $checkIn, \DateTimeImmutable $checkOut): self
    {
        $checkIn = self::toDay($checkIn);
        $checkOut = self::toDay($checkOut);

        if ($checkOut <= $checkIn) {
            throw InvalidStayPeriod::checkOutNotAfterCheckIn($checkIn, $checkOut);
        }

        return new self($checkIn, $checkOut);
    }

    /**
     * Midnight of the same calendar day, in the default timezone, so comparisons are day against day.
     */
    public static function toDay(\DateTimeImmutable $date): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromFormat('!Y-m-d', $date->format('Y-m-d'));
    }

    public function checkIn(): \DateTimeImmutable
    {
        return $this->checkIn;
    }

    public function checkOut(): \DateTimeImmutable
    {
        return $this->checkOut;
    }

    public function nights(): int
    {
        return $this->checkIn->diff($this->checkOut)->days;
    }
}
