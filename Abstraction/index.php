
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q4

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

echo "===== STUDENT LAB REPORT EXPORTER =====\n\n";

// Student score records
$rows = [
    [
        'Student' => 'John Mensah',
        'Student ID' => '12345678',
        'Score' => 85
    ],
    [
        'Student' => 'Mary Owusu',
        'Student ID' => '23456789',
        'Score' => 76
    ],
    [
        'Student' => 'Peter Asare',
        'Student ID' => '34567890',
        'Score' => 68
    ]
];

// Create exporters
$csvExporter = new CsvExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

// Export CSV
echo "CSV REPORT:\n\n";

echo $csvExporter->export($rows) . "\n\n";

// Export Markdown
echo "MARKDOWN REPORT:\n\n";

echo $markdownExporter->export($rows) . "\n\n";

// Save both reports
echo "SAVING REPORTS:\n";

$csvFile = saveReport(
    $csvExporter,
    $rows,
    "student-scores"
);

$markdownFile = saveReport(
    $markdownExporter,
    $rows,
    "student-scores"
);

echo "CSV saved to: " . $csvFile . "\n";
echo "Markdown saved to: " . $markdownFile . "\n";

// Test abstract class instantiation
echo "\nTESTING ABSTRACT CLASS:\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
