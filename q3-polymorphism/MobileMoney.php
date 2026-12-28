<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 3: Polymorphism (Checkout Payment Methods)

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (strlen($phone) !== 10 || !str_starts_with($phone, '0') || !ctype_digit($phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}