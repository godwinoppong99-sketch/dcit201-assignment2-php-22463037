<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 2
require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getExtraDetails(): string
    {
        return parent::getExtraDetails() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}
