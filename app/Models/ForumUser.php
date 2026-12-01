<?php

declare(strict_types=1);

namespace App\Models;

class ForumUser extends AbstractEntity
{
    public function __construct(
        int $id,
        string $createdAt,
        private string $name,
        private string $email
    ) {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "User #{$this->id}: {$this->name} ({$this->email})";
    }
}
