<?php

declare(strict_types=1);

namespace App\Tasks;

use InvalidArgumentException;

abstract class Vehicle
{
    abstract public function calculateTravelTime(float $distance): float;

    protected function validateDistance(float $distance): void
    {
        if ($distance < 0) {
            throw new InvalidArgumentException('Distance cannot be negative');
        }
    }
}
