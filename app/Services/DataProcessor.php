<?php

declare(strict_types=1);

function findDescendingIndices(array $numbers): array
{
    $indices = [];

    for ($i = 0; $i < count($numbers) - 1; $i++) {
        if ($numbers[$i] > $numbers[$i + 1]) {
            $indices[] = $i;
        }
    }

    return $indices;
}

function findConsonantWords(string $text): array
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

    return array_filter($words, function (string $word): bool {
        return preg_match(
            '/^[бвгґджзйклмнпрстфхцчшщbcdfghjklmnpqrstvwxyz]/iu',
            $word
        ) === 1;
    });
}

function shuffleWordCharacters(string $text): string
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

    for ($i = 1; $i < count($words) - 1; $i++) {
        $characters = preg_split('//u', $words[$i], -1, PREG_SPLIT_NO_EMPTY);

        shuffle($characters);

        $words[$i] = implode('', $characters);
    }

    return implode(' ', $words);
}
