<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4 Test

require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['StudentID' => '22461089', 'Name' => 'ADZINYO VICTORIA', 'Quiz' => 18, 'Lab' => 20, 'Exam' => 50],
    ['StudentID' => '22485204', 'Name' => 'MENSAH KOFI', 'Quiz' => 15, 'Lab' => 17, 'Exam' => 42],
    ['StudentID' => '22497711', 'Name' => 'OWUSU ABENA', 'Quiz' => 20, 'Lab' => 19, 'Exam' => 47],
];

echo "=== Q4: Abstraction - Report Exporters ===" . PHP_EOL . PHP_EOL;

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo '--- CSV export (extension: ' . $csv->getFileExtension() . ') ---' . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;

echo '--- Markdown export (extension: ' . $markdown->getFileExtension() . ') ---' . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

echo "--- Saving reports ---" . PHP_EOL;
echo 'CSV file: ' . saveReport($csv, $rows, 'lab_scores') . PHP_EOL;
echo 'Markdown file: ' . saveReport($markdown, $rows, 'lab_scores') . PHP_EOL;

echo PHP_EOL . "--- try/catch: abstract class cannot be instantiated ---" . PHP_EOL;
try {
    $broken = new ReportExporter('Broken Report', '2026-12-28');
    echo 'ReportExporter was instantiated (wrong): ' . get_class($broken) . PHP_EOL;
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}
