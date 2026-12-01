<?php
namespace Tests\Unit\StupidTest;

use PHPUnit\Framework\TestCase;

class StupidTest extends TestCase {
    public function testTrueIsTrue() {
        // Arrange
        $returnValue = true;
        // Act

        // Assert
        $this->assertEquals(true, $returnValue);
    }
}
