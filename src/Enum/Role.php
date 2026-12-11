<?php

declare(strict_types=1);

// src/Enum/Role.php

namespace App\Enum;

enum Role: string
{
    case EMPLOYEE = 'ROLE_EMPLOYEE';
    case MANAGER = 'ROLE_MANAGER';
    case HR = 'ROLE_HR';
    case ADMIN = 'ROLE_ADMIN';
}
