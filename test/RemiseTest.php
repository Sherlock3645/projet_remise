<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalculDixPourcent(): void
    {
        $remise = new Remise();

        $this->assertEquals(10.0, $remise->calcul(100));
    }

    public function testCalculSurDeuxCents(): void
    {
        $remise = new Remise();

        $this->assertEquals(20.0, $remise->calcul(200));
    }

    public function testCalculSurZero(): void
    {
        $remise = new Remise();

        $this->assertEquals(0.0, $remise->calcul(0));
    }

    public function testCalculAvecNombreDecimal(): void
    {
        $remise = new Remise();

        $this->assertEquals(12.5, $remise->calcul(125));
    }
}
