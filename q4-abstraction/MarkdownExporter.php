<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $columnLine = '| ' . implode(' | ', $columns) . ' |';

        $dividerValues = [];
        foreach ($columns as $column) {
            $dividerValues[] = '---';
        }

        $dividerLine = '| ' . implode(' | ', $dividerValues) . ' |';
        return $heading . PHP_EOL . PHP_EOL . $columnLine . PHP_EOL . $dividerLine;
    }

    protected function formatRow(array $row): string
    {
        $values = [];

        foreach ($row as $value) {
            $values[] = (string) $value;
        }

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
