<?php
declare(strict_types=1);

// Name: Godwin Oppong | Student ID: 22463037 | Question 2
class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // This final method keeps the summary format the same for every product.
    // Child classes add their own text by overriding getExtraDetails().
    final public function getSummary(): string
    {
        return sprintf(
            '%s (%s) - GHS %.2f%s',
            $this->name,
            $this->sku,
            $this->price,
            $this->getExtraDetails()
        );
    }

    protected function getExtraDetails(): string
    {
        return '';
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $discountAmount = $this->price * $percent / 100;
        $this->price -= $discountAmount;
    }
}
