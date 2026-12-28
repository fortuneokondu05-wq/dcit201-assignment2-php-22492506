<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 3: Polymorphism (Checkout Payment Methods)

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}