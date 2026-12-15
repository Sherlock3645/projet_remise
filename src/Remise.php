<?php

class Remise
{
    public float $remise = 10.0;

    public function calcul(float $montant): float
    {
        return $montant * ($this->remise / 100);
    }
}
