<?php

namespace Tests\Unit\StupidTest;

use PHPUnit\Framework\TestCase;

class StupidTest extends TestCase
{
    public function testTrueIsTrue(): void
    {
        // Arrange
        $returnValue = true;
        // Act

        // Assert
        $this->assertEquals(true, $returnValue);
    }
}
