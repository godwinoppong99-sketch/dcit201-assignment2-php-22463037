<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 3
require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        $lastFourDigits = substr($this->cardNumber, -4);
        return 'Card ending in ' . $lastFourDigits;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
