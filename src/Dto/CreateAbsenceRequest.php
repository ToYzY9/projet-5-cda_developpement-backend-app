<?php

declare(strict_types=1);

// src/Dto/CreateAbsenceRequest.php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CreateAbsenceRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Positive]
        public readonly ?int $absenceTypeId = null,
        #[Assert\NotBlank]
        #[Assert\Date]
        public readonly ?string $startDate = null,
        #[Assert\NotBlank]
        #[Assert\Date]
        #[Assert\GreaterThanOrEqual(propertyPath: 'startDate')]
        public readonly ?string $endDate = null,
        #[Assert\Length(max: 255)]
        public readonly ?string $comment = null,
    ) {
    }
}
