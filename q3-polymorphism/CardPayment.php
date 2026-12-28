<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 3: Polymorphism (Checkout Payment Methods)

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return "Card ending in " . $lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}