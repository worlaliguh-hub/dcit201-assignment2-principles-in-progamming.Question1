<?php
declare(strict_types=1);

// Name: Delanyo Worlali Guh
// Student ID: 22438434
// Question 1: Encapsulation - test program

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, mixed $result): void
{
    if (is_bool($result)) {
        $result = $result ? 'true' : 'false';
    }
    echo $label . ' -> ' . $result . PHP_EOL;
}

$student = new StudentRecord('20241234', '  Ama Mensah  ');
echo "Created: " . $student->studentId . ' / "' . $student->getName() . '"' . PHP_EOL;

echo PHP_EOL . "--- Adding scores ---" . PHP_EOL;
show('Add DCIT 201: 85',            $student->addScore('DCIT 201', 85));
show('Add DCIT 205: 72.5',          $student->addScore('DCIT 205', 72.5));
show('Add MATH 121: 58',            $student->addScore('MATH 121', 58));
show('Add UGRC 110: 49',            $student->addScore('UGRC 110', 49));
show('Add DCIT 201 again (duplicate)', $student->addScore('DCIT 201', 90));
show('Add DCIT 301: 101 (too high)', $student->addScore('DCIT 301', 101));
show('Add DCIT 302: -1 (too low)',   $student->addScore('DCIT 302', -1));
show('Add "dcit 303" (bad code)',    $student->addScore('dcit 303', 60));
show('Add "DCIT303" (no space)',     $student->addScore('DCIT303', 60));
show('Add "DCI 303" (3 letters)',    $student->addScore('DCI 303', 60));

echo PHP_EOL . "--- Summary ---" . PHP_EOL;
show('Course count', $student->getCourseCount());
show('Average', number_format($student->getAverage(), 2));
show('Score for DCIT 205', $student->getScore('DCIT 205'));
show('Score for CSCI 999 (not added)', $student->getScore('CSCI 999') ?? 'null');

echo PHP_EOL . "--- Grades ---" . PHP_EOL;
show('DCIT 201 (85)',  $student->getGrade('DCIT 201'));
show('DCIT 205 (72.5)', $student->getGrade('DCIT 205'));
show('MATH 121 (58)',  $student->getGrade('MATH 121'));
show('UGRC 110 (49)',  $student->getGrade('UGRC 110'));
show('CSCI 999 (not added)', $student->getGrade('CSCI 999'));

echo PHP_EOL . "--- Grade boundaries ---" . PHP_EOL;
$boundaries = new StudentRecord('20240001', 'Boundary Test');
$i = 100;
foreach ([100, 80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0] as $mark) {
    $code = 'TEST ' . $i++;
    $boundaries->addScore($code, (float) $mark);
    echo str_pad((string) $mark, 4) . '=> ' . $boundaries->getGrade($code) . PHP_EOL;
}
show('Average of empty record', number_format((new StudentRecord('20240002', 'Empty'))->getAverage(), 2));

echo PHP_EOL . "--- Rules that must fail ---" . PHP_EOL;

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

$student->setName('  Ama K. Mensah ');
echo 'Name after setName (trimmed): "' . $student->getName() . '"' . PHP_EOL;

try {
    echo $student->scores;
} catch (Error $e) {
    echo 'Reading $scores from outside: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->scores = ['DCIT 201' => 100.0];
} catch (Error $e) {
    echo 'Writing $scores from outside: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . PHP_EOL;
}

foreach (['1234567', '123456789', '2024abcd', ''] as $badId) {
    try {
        new StudentRecord($badId, 'Bad Id');
    } catch (InvalidArgumentException $e) {
        echo 'Bad ID "' . $badId . '" rejected: ' . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "--- Final ---" . PHP_EOL;
echo $student->studentId . ' | ' . $student->getName() . ' | courses: '
    . $student->getCourseCount() . ' | average: ' . number_format($student->getAverage(), 2) . PHP_EOL;
