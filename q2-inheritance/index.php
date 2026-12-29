<?php

// Samuel Amartey-Amarh 22472783

declare(strict_types=1);

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

// Create products
$food1 = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2026-01-10");

$food2 = new FoodItem("Milk Powder", 80, "FD-002", "2027-06-15");

$electronic = new ElectronicItem("Laptop", 4500, "EL-001", 24);

$phone = new SmartPhone("Samsung Phone", 3000, "SP-001", 12, 256);

// Display product summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nEXPIRY CHECK\n";

var_dump($food1->isExpired("2026-12-29"));
var_dump($food2->isExpired("2026-12-29"));

// Apply discount to phone
echo "\nPHONE AFTER 10% DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Check inheritance
echo "\nINHERITANCE CHECK\n";

var_dump($phone instanceof Product);

echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
