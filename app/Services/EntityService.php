<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\LoggerInterface;
use Exception;

class EntityService
{
    public function __construct(
        private LoggerInterface $logger
    ) {}

    public function processTopic(string $title, string $content): bool
    {
        $this->logger->log('Processing forum topic: '.$title);

        $result = createTopic($title, $content);

        if ($result) {
            $this->logger->log('Topic successfully validated.');
        } else {
            $this->logger->log('Topic validation failed.');
        }

        return $result;
    }
}

function createTopic(string $title, string $content): bool
{
    return trim($title) !== '' && trim($content) !== '';
}

function applyDiscount(float $price, float $discount): float
{
    if ($discount < 0 || $discount > 100) {
        throw new Exception('Неприпустиме значення знижки!');
    }

    return $price - ($price * ($discount / 100));
}
