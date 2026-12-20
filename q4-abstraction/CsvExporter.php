<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];

        foreach ($row as $value) {
            $values[] = (string) $value;
        }

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
