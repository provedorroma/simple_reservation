<?php

namespace App\Reservation\Domain\Exception;

final class CheckInInThePast extends ReservationException
{
    public static function create(\DateTimeImmutable $checkIn): self
    {
        return new self(\sprintf('Check-in %s cannot be in the past.', $checkIn->format('Y-m-d')));
    }
}
