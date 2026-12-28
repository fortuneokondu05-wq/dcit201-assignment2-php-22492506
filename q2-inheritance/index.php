<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 2: Inheritance (Campus Shop Products)

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Question 2: Campus Shop Products ===\n";

$today = "2026-12-27";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Evaporated Milk", 18.50, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 250.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 3500.00, "SP-201", 24, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is rice expired (today $today)? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is milk expired (today $today)? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

// Apply discount to smartphone (inherited from Product)
$phone->applyDiscount(10);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

// Prove SmartPhone is a Product
echo "phone instanceof SmartPhone: " . ($phone instanceof SmartPhone ? "true" : "false") . "\n";
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? "true" : "false") . "\n";
echo "phone instanceof Product: " . ($phone instanceof Product ? "true" : "false") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";