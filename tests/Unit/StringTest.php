<?php

namespace Tests\Unit\StringTest;

use PHPUnit\Framework\TestCase;

class StringTest extends TestCase
{

    public function test_strtoupper_produit_une_chaine_en_majuscule(): void
    {
        // Bloc arrange
        $s = "Bonjour le monde";

        // Bloc act
        $maj = strtoupper($s);

        // Bloc assert
        $this->assertEquals("BONJOUR LE MONDE", $maj);
    }

    public function test_exemple_assertions(): void
    {
        // Arrange
        $s = "Bonjour le monde";
        //Act

        // Assert
        $this->assertEquals("Bonjour le monde", $s);
        $this->assertNotEquals("Bonsoir le monde", $s);
        // $this->assertFalse(empty($s));
    }
}
