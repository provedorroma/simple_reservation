<?php

namespace App\Reservation\Application\DTO;

use App\Reservation\Domain\Entity\Reservation;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

/**
 * What the API returns: decoupled from the entity, so the entity can change without breaking clients.
 */
final readonly class ReservationResponseDTO
{
    public function __construct(
        public int $id,
        public string $customerName,
        public string $email,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public \DateTimeImmutable $checkIn,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public \DateTimeImmutable $checkOut,
        public int $nights,
        public int $roomNumber,
        public string $status,
        public \DateTimeImmutable $createdAt,
    ) {
    }

    public static function fromEntity(Reservation $reservation): self
    {
        return new self(
            $reservation->id(),
            $reservation->customerName()->toString(),
            $reservation->email()->toString(),
            $reservation->stayPeriod()->checkIn(),
            $reservation->stayPeriod()->checkOut(),
            $reservation->stayPeriod()->nights(),
            $reservation->roomNumber()->value(),
            $reservation->status()->value,
            $reservation->createdAt(),
        );
    }
}
