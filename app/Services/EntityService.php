<?php

declare(strict_types=1);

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
