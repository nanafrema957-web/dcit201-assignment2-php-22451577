<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 1 - Encapsulation

require_once "StudentRecord.php";

echo "STUDENT RECORD TEST\n\n";

$student = new StudentRecord("22451577", "Nana Abena Frema Agyemang");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

$student->setName("Nana Frema Agyemang");
echo "Updated Name: " . $student->getName() . "\n\n";

echo "Adding DCIT 201: ";
var_export($student->addScore("DCIT 201", 85.0));
echo "\n";

echo "Adding DCIT 202: ";
var_export($student->addScore("DCIT 202", 76.0));
echo "\n";

echo "Adding MATH 201: ";
var_export($student->addScore("MATH 201", 63.0));
echo "\n";

echo "Adding STAT 201: ";
var_export($student->addScore("STAT 201", 42.0));
echo "\n\n";

echo "Adding score above 100: ";
var_export($student->addScore("ECON 201", 105.0));
echo "\n";

echo "Adding duplicate course: ";
var_export($student->addScore("DCIT 201", 90.0));
echo "\n";

echo "Adding badly formatted course code: ";
var_export($student->addScore("dcit201", 70.0));
echo "\n\n";

echo "RESULTS\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";

echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . "\n";
echo "MATH 201 Grade: " . $student->getGrade("MATH 201") . "\n";
echo "STAT 201 Grade: " . $student->getGrade("STAT 201") . "\n";

echo "Missing Course Grade: " . $student->getGrade("COMP 201") . "\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . number_format($student->getAverage(), 2) . "\n\n";

echo "===== ENCAPSULATION TESTS =====\n";

try {
    $student->setName("");
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: " . $error->getMessage() . "\n";
}

try {
    var_dump($student->scores);
} catch (Error $error) {
    echo "Private scores protected: Cannot access scores directly.\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $error) {
    echo "Readonly student ID protected: Cannot change student ID.\n";
}

echo "\nTEST COMPLETE\n";
