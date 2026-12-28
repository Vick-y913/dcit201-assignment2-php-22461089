<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q1 Test

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation - StudentRecord ===" . PHP_EOL . PHP_EOL;

$record = new StudentRecord('22461089', '  Adzinyo Victoria  ');
echo "Record created: {$record->getName()} ({$record->studentId})" . PHP_EOL . PHP_EOL;

echo "--- Valid scores ---" . PHP_EOL;
$validScores = [
    'DCIT 201' => 85.0,
    'DCIT 203' => 78.0,
    'DCIT 205' => 72.0,
    'DCIT 207' => 64.0,
    'DCIT 209' => 49.0,
];
foreach ($validScores as $courseCode => $score) {
    $added = $record->addScore($courseCode, $score);
    echo sprintf('%s = %.1f -> %s', $courseCode, $score, $added ? 'accepted' : 'rejected') . PHP_EOL;
}

echo PHP_EOL . "--- Invalid scores ---" . PHP_EOL;
$badAttempts = [
    ['DCIT 211', 120.0, 'score above 100'],
    ['DCIT 213', -5.0, 'score below 0'],
    ['DCIT 201', 90.0, 'duplicate course'],
    ['dcit 201', 70.0, 'lowercase course code'],
    ['DCIT201', 70.0, 'missing space in course code'],
    ['DCIT 20', 70.0, 'too few digits in course code'],
];
foreach ($badAttempts as [$courseCode, $score, $reason]) {
    $added = $record->addScore($courseCode, $score);
    echo sprintf('%s = %.1f (%s) -> %s', $courseCode, $score, $reason, $added ? 'accepted' : 'rejected') . PHP_EOL;
}

echo PHP_EOL . "--- Summary ---" . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Score for DCIT 299 (not added): ' . ($record->getScore('DCIT 299') ?? 'null') . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;

echo PHP_EOL . "--- Grades ---" . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'DCIT 205', 'DCIT 207', 'DCIT 209', 'DCIT 299'] as $courseCode) {
    echo $courseCode . ': ' . $record->getGrade($courseCode) . PHP_EOL;
}

echo PHP_EOL . "--- try/catch tests ---" . PHP_EOL;

try {
    $record->setName('   ');
    echo 'Empty name was accepted (wrong)' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    $badRecord = new StudentRecord('12345', 'Test Student');
    echo 'Bad student ID was accepted (wrong): ' . $badRecord->studentId . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Bad student ID rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo 'Private scores read from outside: ' . $record->scores['DCIT 201'] . PHP_EOL;
} catch (Error $e) {
    echo 'Private scores blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
    echo 'studentId was changed to ' . $record->studentId . ' (wrong)' . PHP_EOL;
} catch (Error $e) {
    echo 'studentId change blocked: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . 'Name after all tests: ' . $record->getName() . PHP_EOL;
echo 'Student ID after all tests: ' . $record->studentId . PHP_EOL;
