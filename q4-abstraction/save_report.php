<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputFolder = __DIR__ . DIRECTORY_SEPARATOR . 'output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $safeBaseName = basename($basename);
    $fileName = $safeBaseName . '.' . $e->getFileExtension();
    $fullPath = $outputFolder . DIRECTORY_SEPARATOR . $fileName;
    $content = $e->export($rows);

    if (file_put_contents($fullPath, $content) === false) {
        throw new RuntimeException('Could not save the report.');
    }

    return 'output/' . $fileName;
}
