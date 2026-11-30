<?php

declare(strict_types=1);

namespace App\Tasks;

class ExpressTrain extends Train
{
    protected const SPEED = 200.0;

    public function calculateTravelTime(float $distance): float
    {
        return parent::calculateTravelTime($distance)
            * parent::SPEED / self::SPEED;
    }
}
