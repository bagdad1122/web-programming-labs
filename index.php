<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\EntityFactory;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Services\FileLogger;
use App\Tasks\Car;
use App\Tasks\ExpressTrain;
use App\Tasks\Group;
use App\Tasks\SquareMatrix;
use App\Tasks\Student;
use App\Tasks\Train;
use Faker\Factory;

use function App\Services\applyDiscount;
use function App\Services\createTopic;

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

echo '<hr>';
echo '<h1>Web Forum - Laboratory Work 4</h1>';

echo '<h2>Task 1. Singleton Pattern</h2>';

$db1 = Database::getInstance();
$db2 = Database::getInstance();

echo '<br>';
echo 'Same instance: '.($db1 === $db2 ? 'Yes' : 'No');

echo '<h2>Task 2. Factory and Inheritance</h2>';

$user = EntityFactory::createEntity('user', [
    'id' => 1,
    'createdAt' => '2026-11-30',
    'name' => 'Forum User',
    'email' => 'user@example.com',
]);

$topic = EntityFactory::createEntity('topic', [
    'id' => 2,
    'createdAt' => '2026-11-30',
    'title' => 'PHP Development',
    'content' => 'Discussion about OOP in PHP',
    'status' => 'open',
]);

echo $user->getDetails().'<br>';
echo $topic->getDetails().'<br>';

echo '<h2>Task 3. Interface and Trait</h2>';

echo '<pre>';
echo htmlspecialchars($topic->exportToJson());
echo '</pre>';

echo '<h2>Task 4. Dependency Injection</h2>';

$consoleLogger = new ConsoleLogger;
$service = new EntityService($consoleLogger);

$service->processTopic(
    'PHP Development',
    'Discussion about OOP'
);

$fileLogger = new FileLogger;
$anotherService = new EntityService($fileLogger);

$anotherService->processTopic(
    'Laravel Framework',
    'Discussion about Laravel'
);

echo '<h2>Task 6. Individual Variant 8</h2>';
echo '<h3>6.1. Student and Group Composition</h3>';

$group = new Group(1, 'IPZ-41');

$group->addStudent(new Student(1, 'Ivan', 'Petrenko', '2004-05-12'));
$group->addStudent(new Student(2, 'Anna', 'Kovalenko', '2004-08-21'));
$group->addStudent(new Student(3, 'Maxim', 'Shevchenko', '2003-11-03'));

echo 'Group: '.$group->name.'<br>';

echo '<b>Initial student list:</b><br>';

foreach ($group->getStudents() as $student) {
    echo $student->getDetails().'<br>';
}

$found = $group->searchStudent('Kovalenko');

echo '<br><b>Search result:</b><br>';
echo $found ? $found->getDetails() : 'Student not found';

$group->removeStudent(1);

echo '<br><br><b>Student list after removal:</b><br>';

foreach ($group->getStudents() as $student) {
    echo $student->getDetails().'<br>';
}

echo 'Total students: '.count($group->getStudents());

echo '<h3>6.2. Vehicle Inheritance</h3>';

$distance = 240.0;

$car = new Car;
$train = new Train;
$expressTrain = new ExpressTrain;

echo 'Distance: '.$distance.' km<br>';

echo 'Car travel time: '
    .$car->calculateTravelTime($distance).' hours<br>';

echo 'Train travel time: '
    .$train->calculateTravelTime($distance).' hours<br>';

echo 'Express train travel time: '
    .$expressTrain->calculateTravelTime($distance).' hours<br>';

echo '<h3>6.3. Square Matrix</h3>';

$matrixData = [
    [1, 2, 3],
    [0, 4, 5],
    [1, 0, 6],
];

$matrix = new SquareMatrix($matrixData);

echo 'Original matrix:<br><pre>';

foreach ($matrixData as $row) {
    echo implode(' ', $row).PHP_EOL;
}

echo '</pre>';

echo 'Main diagonal sum: '.$matrix->diagonalSum().'<br>';
echo 'Determinant: '.$matrix->determinant().'<br>';
