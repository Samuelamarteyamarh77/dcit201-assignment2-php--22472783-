<?php

// Name: YOUR FULL NAME
// Student ID: YOUR STUDENT ID
// Question 1: Encapsulation

declare(strict_types=1);

require_once "StudentRecord.php";

// Create a student record
$student = new StudentRecord("12345678", "Samuel");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "ADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 72));
var_dump($student->addScore("DCIT 205", 64));

// Test invalid entries
echo "\nTESTING INVALID SCORES\n";

var_dump($student->addScore("DCIT 207", 110));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT201", 80));

// Display average and course count
echo "\nAVERAGE: " . $student->getAverage() . "\n";
echo "COURSE COUNT: " . $student->getCourseCount() . "\n";

// Display grades
echo "\nGRADES\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 209: " . $student->getGrade("DCIT 209") . "\n";

// Test empty name
echo "\nTESTING EMPTY NAME\n";

try {
    $student->setName("");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test private scores
echo "\nTESTING PRIVATE SCORES\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Cannot access private scores.\n";
}

// Test readonly student ID
echo "\nTESTING READONLY STUDENT ID\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Cannot change readonly student ID.\n";
}
