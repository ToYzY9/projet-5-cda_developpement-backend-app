<?php

declare(strict_types=1);

// src/Service/WorkingDaysCalculator.php

namespace App\Service;

class WorkingDaysCalculator
{
    public function calculate(\DateTimeImmutable $start, \DateTimeImmutable $end): int
    {
        $count = 0;
        $current = $start;
        while ($current <= $end) {
            if ((int) $current->format('N') < 6) {
                $count++;
            }
            $current = $current->modify('+1 day');
        }
        return $count;
    }
}
