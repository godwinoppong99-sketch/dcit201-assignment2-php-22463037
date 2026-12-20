<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 2
require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    protected function getExtraDetails(): string
    {
        return ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}
