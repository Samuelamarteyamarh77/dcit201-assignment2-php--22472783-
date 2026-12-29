<?php
//Samuel Amartey-Amarh 22472783
declare(strict_types=1);

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

// Create student records
$rows = [
    ["Name" => "Samuel", "Course" => "DCIT 201", "Score" => 85],
    ["Name" => "John", "Course" => "DCIT 203", "Score" => 72],
    ["Name" => "Mary", "Course" => "DCIT 205", "Score" => 90]
];

// Create exporters
$csv = new CsvExporter("Student Lab Scores", "2026-12-29");

$markdown = new MarkdownExporter("Student Lab Scores", "2026-12-29");

// Export CSV
echo "CSV REPORT\n";
echo "----------\n";

echo $csv->export($rows) . "\n";

// Export Markdown
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";

echo $markdown->export($rows) . "\n";

// Function to save reports
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $filePath = "output/" . $basename . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

// Save both reports
echo "\nSAVING REPORTS\n";

echo saveReport($csv, $rows, "student_scores") . "\n";

echo saveReport($markdown, $rows, "student_scores") . "\n";

// Test abstract class
echo "\nTESTING ABSTRACT CLASS\n";

try {
    $test = new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Error: Cannot create an object from an abstract class.\n";
}
