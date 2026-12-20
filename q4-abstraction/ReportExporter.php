<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        private string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = [];

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }

        $lines = [];
        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}
