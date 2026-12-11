<?php

declare(strict_types=1);

// src/Enum/AbsenceStatus.php

namespace App\Enum;

enum AbsenceStatus: string
{
    case PENDING = 'PENDING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
}
