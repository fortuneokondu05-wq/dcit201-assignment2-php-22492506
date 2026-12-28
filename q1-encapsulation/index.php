<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 1: Encapsulation (Student Academic Record)

require_once 'StudentRecord.php';

echo "=== Question 1: Student Academic Record ===\n";

$record = new StudentRecord("22492506", "  Okondu Fortune Chibuikem  ");
echo "Student: " . $record->getName() . " (ID: " . $record->studentId . ")\n\n";

// Valid scores
echo "Add DCIT 201 (84): " . ($record->addScore("DCIT 201", 84) ? "true" : "false") . "\n";
echo "Add DCIT 203 (76): " . ($record->addScore("DCIT 203", 76) ? "true" : "false") . "\n";
echo "Add MATH 223 (68): " . ($record->addScore("MATH 223", 68) ? "true" : "false") . "\n";

// Invalid scores
echo "Add DCIT 205 (105 - above 100): " . ($record->addScore("DCIT 205", 105) ? "true" : "false") . "\n";
echo "Add DCIT 201 (90 - duplicate): " . ($record->addScore("DCIT 201", 90) ? "true" : "false") . "\n";
echo "Add dcit209 (70 - bad format): " . ($record->addScore("dcit209", 70) ? "true" : "false") . "\n";

// Summary and grades
echo "\nCourses added: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";
echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade for MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade for STAT 221 (not added): " . $record->getGrade("STAT 221") . "\n\n";

// Reject empty name
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

// Cannot access private $scores from outside
try {
    echo $record->scores["DCIT 201"];
} catch (Error $e) {
    echo "Private \$scores blocked: " . $e->getMessage() . "\n";
}

// Cannot modify readonly $studentId
try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Readonly \$studentId blocked: " . $e->getMessage() . "\n";
}