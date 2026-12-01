<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\ExportableInterface;
use App\Traits\JsonExportTrait;

class ForumTopic extends AbstractEntity implements ExportableInterface
{
    use JsonExportTrait;

    public function __construct(
        int $id,
        string $createdAt,
        private string $title,
        private string $content,
        private string $status
    ) {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "Topic #{$this->id}: {$this->title} ({$this->status})";
    }
}
