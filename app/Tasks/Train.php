<?php

declare(strict_types=1);

namespace App\Tasks;

class Train extends Car
{
    protected const SPEED = 120.0;

    public function calculateTravelTime(float $distance): float
    {
        return parent::calculateTravelTime($distance)
            * parent::SPEED / self::SPEED;
    }
}
