<?php

declare(strict_types=1);

namespace App\Tasks;

class Student
{
    public function __construct(
        public readonly int $id,
        public string $name,
        public string $surname,
        public string $birthday
    ) {}

    public function getDetails(): string
    {
        return "{$this->id}. {$this->name} {$this->surname} ({$this->birthday})";
    }
}
