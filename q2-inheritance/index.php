<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 2
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-12-10');
$milk = new FoodItem('Milk 1L', 18.50, 'FD-002', '2027-05-01');
$headphones = new ElectronicItem('Wireless Headphones', 250.00, 'EL-010', 12);
$phone = new SmartPhone('Campus Phone', 1800.00, 'EL-020', 24, 256);

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $headphones->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo 'Rice expired: ' . ($rice->isExpired('2026-12-20') ? 'yes' : 'no') . PHP_EOL;
echo 'Milk expired: ' . ($milk->isExpired('2026-12-20') ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
