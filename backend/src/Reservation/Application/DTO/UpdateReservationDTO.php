<?php

namespace App\Reservation\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateReservationDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $customerName = '',

        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 255)]
        public string $email = '',

        // No "not in the past" check here: a current guest keeps their past check-in.
        // The entity decides, because only a *changed* check-in must not be in the past.
        #[Assert\NotNull]
        public ?\DateTimeImmutable $checkIn = null,

        #[Assert\NotNull]
        #[Assert\GreaterThan(propertyPath: 'checkIn')]
        public ?\DateTimeImmutable $checkOut = null,
    ) {
    }
}
