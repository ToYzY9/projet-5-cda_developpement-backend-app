<?php
// src/Enum/AbsenceStatus.php
namespace App\Enum;

enum AbsenceStatus: string
{
    case PENDING = 'PENDING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
    case CANCELLED = 'CANCELLED';
}