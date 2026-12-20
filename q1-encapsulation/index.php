<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 1
require_once __DIR__ . '/StudentRecord.php';

try {
    new StudentRecord('1234', 'Invalid ID Student');
} catch (InvalidArgumentException $error) {
    echo 'Invalid student ID rejected: ' . $error->getMessage() . PHP_EOL;
}

$record = new StudentRecord('22463037', ' Godwin Oppong ');

echo 'Student: ' . $record->getName() . PHP_EOL;
echo 'Add DCIT 201 score: ' . ($record->addScore('DCIT 201', 85) ? 'true' : 'false') . PHP_EOL;
echo 'Add DCIT 202 score: ' . ($record->addScore('DCIT 202', 77) ? 'true' : 'false') . PHP_EOL;
echo 'Add DCIT 203 score: ' . ($record->addScore('DCIT 203', 68) ? 'true' : 'false') . PHP_EOL;
echo 'Reject score above 100: ' . ($record->addScore('DCIT 204', 105) ? 'true' : 'false') . PHP_EOL;
echo 'Reject duplicate course: ' . ($record->addScore('DCIT 201', 90) ? 'true' : 'false') . PHP_EOL;
echo 'Reject badly formatted course: ' . ($record->addScore('dcit 205', 60) ? 'true' : 'false') . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'DCIT 203 grade: ' . $record->getGrade('DCIT 203') . PHP_EOL;
echo 'Missing course grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo 'Private scores blocked: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo 'Readonly student ID blocked: ' . $error->getMessage() . PHP_EOL;
}
