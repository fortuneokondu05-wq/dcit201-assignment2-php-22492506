<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 2: Inheritance (Campus Shop Products)

require_once 'Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}