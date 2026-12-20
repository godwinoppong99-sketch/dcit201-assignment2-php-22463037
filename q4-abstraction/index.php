<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/save_report.php';

$rows = [
    ['student' => 'Ama Mensah', 'dcit201' => 85, 'dcit202' => 77],
    ['student' => 'Kojo Asare', 'dcit201' => 74, 'dcit202' => 91],
    ['student' => 'Esi Boateng', 'dcit201' => 62, 'dcit202' => 88],
];

try {
    new ReportExporter('Test report', '2026-12-20');
} catch (Error $error) {
    echo 'Abstract class cannot be created: ' . $error->getMessage() . PHP_EOL;
}

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-20');
$markdownExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-20');

echo 'CSV report:' . PHP_EOL;
echo $csvExporter->export($rows);
echo 'Markdown report:' . PHP_EOL;
echo $markdownExporter->export($rows);

$csvPath = saveReport($csvExporter, $rows, 'student-scores');
$markdownPath = saveReport($markdownExporter, $rows, 'student-scores');

echo 'Saved CSV: ' . $csvPath . PHP_EOL;
echo 'Saved Markdown: ' . $markdownPath . PHP_EOL;
