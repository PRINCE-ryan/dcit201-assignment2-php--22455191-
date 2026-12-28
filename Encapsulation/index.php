
<?php
declare(strict_types=1);

// Acheampong Prince Ryan 22455191  Q1

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("12345678", "John Mensah");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "ADDING VALID SCORES:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 76.0));
var_dump($student->addScore("DCIT 203", 68.0));

echo "\nTESTING INVALID SCORE:\n";
var_dump($student->addScore("DCIT 204", 120.0));

echo "\nTESTING DUPLICATE COURSE:\n";
var_dump($student->addScore("DCIT 201", 90.0));

echo "\nTESTING INVALID COURSE CODE:\n";
var_dump($student->addScore("dcit201", 80.0));

echo "\nACADEMIC SUMMARY:\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "\nCOURSE GRADES:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";

echo "\nTESTING EMPTY NAME:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTESTING PRIVATE SCORES:\n";

try {
    var_dump($student->scores);
} catch (Throwable $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

echo "\nTESTING READONLY STUDENT ID:\n";

try {
    $student->studentId = "87654321";
} catch (Throwable $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}

echo "\nTESTING INVALID STUDENT ID:\n";

try {
    $invalidStudent = new StudentRecord("12345", "Peter");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
