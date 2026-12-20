<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 3
require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
