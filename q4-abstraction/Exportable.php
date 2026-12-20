<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 4
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
