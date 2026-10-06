<?php

namespace App\Reservation\Domain\Exception;

final class InvalidStayPeriod extends ReservationException
{
    public static function checkOutNotAfterCheckIn(\DateTimeImmutable $checkIn, \DateTimeImmutable $checkOut): self
    {
        return new self(\sprintf('Check-out %s must be after check-in %s.', $checkOut->format('Y-m-d'), $checkIn->format('Y-m-d')));
    }
}
