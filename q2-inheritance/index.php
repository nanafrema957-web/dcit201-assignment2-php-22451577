<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 2 - Inheritance

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "CAMPUS SHOP PRODUCT TEST\n\n";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-12-01"
);

$food2 = new FoodItem(
    "Breakfast Cereal",
    65.00,
    "FD-002",
    "2027-06-30"
);

$electronic = new ElectronicItem(
    "Wireless Headphones",
    350.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    2500.00,
    "PH-001",
    24,
    256
);

echo "PRODUCT SUMMARIES\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "FOOD EXPIRY CHECK\n";

echo "Jasmine Rice expired: ";
var_export($food1->isExpired("2026-12-28"));
echo "\n";

echo "Breakfast Cereal expired: ";
var_export($food2->isExpired("2026-12-28"));
echo "\n\n";

echo "SMARTPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "INHERITANCE TEST\n";

echo "Is SmartPhone a Product? ";
var_export($phone instanceof Product);
echo "\n";

echo "Is SmartPhone an ElectronicItem? ";
var_export($phone instanceof ElectronicItem);
echo "\n";

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: "
    . get_parent_class(ElectronicItem::class) . "\n";

echo "\nTEST COMPLETE\n";
