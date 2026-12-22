<?php

namespace App\Reservation\Domain\Exception;

final class InvalidRoomNumber extends ReservationException
{
    public static function because(string $value): self
    {
        return new self(\sprintf('"%s" is not a valid room number.', $value));
    }
}