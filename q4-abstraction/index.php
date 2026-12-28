<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 4: Abstraction (Report Exporters)

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = "output";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . "/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows) . "\n");
    return $path;
}

echo "=== Question 4: Report Exporters ===\n\n";

$scores = [
    ["StudentID" => "22492506", "Name" => "Okondu Fortune Chibuikem", "Course" => "DCIT 201", "Score" => 84],
    ["StudentID" => "22491122", "Name" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 78],
    ["StudentID" => "22493344", "Name" => "Kojo Boateng", "Course" => "DCIT 201", "Score" => 91],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$md = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "--- CSV Export ---\n";
echo $csv->export($scores) . "\n\n";

echo "--- Markdown Export ---\n";
echo $md->export($scores) . "\n\n";

$csvPath = saveReport($csv, $scores, "scores");
$mdPath = saveReport($md, $scores, "scores");
echo "Saved CSV to: " . $csvPath . "\n";
echo "Saved Markdown to: " . $mdPath . "\n\n";

// Show ReportExporter cannot be instantiated
try {
    $exporter = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}