<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 3
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
