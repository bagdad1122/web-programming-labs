<?php

declare(strict_types=1);

namespace App\Tasks;

use InvalidArgumentException;

class SquareMatrix
{
    public function __construct(
        private readonly array $matrix
    ) {
        if (count($matrix) !== 3) {
            throw new InvalidArgumentException('Matrix must be 3x3');
        }

        foreach ($matrix as $row) {
            if (! is_array($row) || count($row) !== 3) {
                throw new InvalidArgumentException('Matrix must be 3x3');
            }
        }
    }

    public function diagonalSum(): float
    {
        return $this->matrix[0][0]
            + $this->matrix[1][1]
            + $this->matrix[2][2];
    }

    public function determinant(): float
    {
        $m = $this->matrix;

        return $m[0][0] * ($m[1][1] * $m[2][2] - $m[1][2] * $m[2][1])
            - $m[0][1] * ($m[1][0] * $m[2][2] - $m[1][2] * $m[2][0])
            + $m[0][2] * ($m[1][0] * $m[2][1] - $m[1][1] * $m[2][0]);
    }
}
