<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 4 - Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

echo "===== REPORT EXPORTER TEST =====\n\n";

// Create student records
$students = [
    [
        "Name" => "Ama",
        "Student ID" => "1001",
        "Score" => 85
    ],
    [
        "Name" => "Kwame",
        "Student ID" => "1002",
        "Score" => 78
    ],
    [
        "Name" => "Abena",
        "Student ID" => "1003",
        "Score" => 92
    ]
];

// Create exporters
$csvExporter = new CsvExporter(
    "Student Lab Scores",
    "2026-12-29"
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-29"
);

// Test CSV export
echo "===== CSV REPORT =====\n";

echo $csvExporter->export($students);

echo "\n";

// Test Markdown export
echo "===== MARKDOWN REPORT =====\n";

echo $markdownExporter->export($students);

echo "\n";

// Save both reports
$csvFile = saveReport(
    $csvExporter,
    $students,
    "student_scores"
);

$markdownFile = saveReport(
    $markdownExporter,
    $students,
    "student_scores"
);

echo "\n===== SAVED REPORTS =====\n";

echo "CSV saved to: " . $csvFile . "\n";

echo "Markdown saved to: " . $markdownFile . "\n";

// Test abstract class instantiation
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {

    $report = new ReportExporter(
        "Student Scores",
        "2026-12-29"
    );

} catch (Error $e) {

    echo "Error caught: Cannot instantiate an abstract class.\n";
}
