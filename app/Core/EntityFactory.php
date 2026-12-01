<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\AbstractEntity;
use App\Models\ForumTopic as Topic;
use App\Models\ForumUser as User;
use InvalidArgumentException;

class EntityFactory
{
    public static function createEntity(string $type, array $data): AbstractEntity
    {
        return match ($type) {
            'user' => new User(
                $data['id'],
                $data['createdAt'],
                $data['name'],
                $data['email']
            ),
            'topic' => new Topic(
                $data['id'],
                $data['createdAt'],
                $data['title'],
                $data['content'],
                $data['status']
            ),
            default => throw new InvalidArgumentException('Unknown entity type'),
        };
    }
}
