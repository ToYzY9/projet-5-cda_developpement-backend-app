<?php

// tests/Unit/Service/WorkingDaysCalculatorTest.php

namespace App\Tests\Unit\Service;

use App\Service\WorkingDaysCalculator;
use PHPUnit\Framework\TestCase;

class WorkingDaysCalculatorTest extends TestCase
{
    // testFullWeekReturnsFiveDays (lundi → dimanche = 5)
    public function testFullWeekReturnsFiveDays(): void
    {
        // Arrange
        $calculator = new WorkingDaysCalculator();
        $start = new \DateTimeImmutable('2027-01-04'); // lundi
        $end = new \DateTimeImmutable('2027-01-10');   // dimanche

        // Act
        $result = $calculator->calculate($start, $end);

        // Assert
        $this->assertSame(5, $result);
    }

    // testWeekendOnlyReturnsZero (samedi → dimanche = 0)
    public function testWeekendOnlyreturnsZero(): void
    {
        // Arrange
        $calculator = new WorkingDaysCalculator();
        $start = new \DateTimeImmutable('2027-01-09'); // samedi
        $end = new \DateTimeImmutable('2027-01-10');   // dimanche

        // Act
        $result = $calculator->calculate($start, $end);

        // Assert
        $this->assertSame(0, $result);
    }

    // testSingleDayReturnsOne (même date de début et de fin, un mercredi)
    public function testSingleDayReturnsOne(): void
    {
        // Arrange
        $calculator = new WorkingDaysCalculator();
        $start = new \DateTimeImmutable('2027-01-06'); // mercredi
        $end = new \DateTimeImmutable('2027-01-06');   // même date

        // Act
        $result = $calculator->calculate($start, $end);

        // Assert
        $this->assertSame(1, $result);
    }
}
