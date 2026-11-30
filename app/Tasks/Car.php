<?php

declare(strict_types=1);

namespace App\Tasks;

class Car extends Vehicle
{
    protected const SPEED = 80.0;

    public function calculateTravelTime(float $distance): float
    {
        parent::validateDistance($distance);

        return $distance / self::SPEED;
    }
}
