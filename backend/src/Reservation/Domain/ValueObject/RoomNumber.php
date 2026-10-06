<?php

namespace App\Reservation\Domain\ValueObject;

use App\Reservation\Domain\Exception\InvalidRoomNumber;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
final readonly class RoomNumber
{
    private function __construct(
        #[ORM\Column(name: 'room_number')]
        private int $value,
    ) {
    }

    public static function fromInt(int $value): self
    {
        if ($value <= 0) {
            throw InvalidRoomNumber::because((string) $value);
        }

        return new self($value);
    }

    public function value(): int
    {
        return $this->value;
    }
}
