<?php

declare(strict_types=1);
use Faker\Factory;

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/app/Services/EntityService.php';

echo '<h1>Web Forum - Laboratory Work 3</h1>';

echo '<h2>Task 1. Arrays</h2>';

require __DIR__.'/app/Models/EntityArray.php';

echo '<h2>Task 2. Typed Functions</h2>';

$result = createTopic('PHP Programming', 'Discussion about PHP');

echo 'Topic validation: '.($result ? 'Success' : 'Failed');

echo '<h2>Task 3. Faker and Closures</h2>';

$faker = Factory::create();

$views = [];

for ($i = 0; $i < 10; $i++) {
    $views[] = $faker->numberBetween(10, 1000);
}

$minThreshold = 500;

$filtered = array_filter($views, function (int $value) use ($minThreshold): bool {
    return $value > $minThreshold;
});

echo 'Topic views: '.implode(', ', $views);
echo '<br>';
echo 'Minimum threshold: '.$minThreshold;
echo '<br>';
echo 'Filtered views: '.implode(', ', $filtered);

echo '<h2>Task 4. Exception Handling</h2>';

try {
    echo applyDiscount(1000, 150);
} catch (Exception $e) {
    echo 'Error: '.$e->getMessage();
} finally {
    echo '<br>Calculation attempt completed.';
}

require_once __DIR__.'/app/Services/DataProcessor.php';

echo '<h2>Task 5. Individual Variant 8</h2>';

echo '<h3>5.1. Array Processing</h3>';

$numbers = [8, 3, 7, 4, 4, 1];
$indices = findDescendingIndices($numbers);

echo 'Original array: '.implode(', ', $numbers);
echo '<br>';
echo 'Indices: '.implode(', ', $indices);
echo '<br>';
echo 'Count: '.count($indices);

echo '<h3>5.2. Consonant Words</h3>';

$text = 'Форум обговорення код ідея тема';
$consonantWords = findConsonantWords($text);

echo 'Original text: '.$text;
echo '<br>';
echo 'Words: '.implode(', ', $consonantWords);
echo '<br>';
echo 'Count: '.count($consonantWords);

echo '<h3>5.3. Character Processing</h3>';

$sentence = 'Forum programming development discussion online';

echo 'Original text: '.$sentence;
echo '<br>';
echo 'Modified text: '.shuffleWordCharacters($sentence);
