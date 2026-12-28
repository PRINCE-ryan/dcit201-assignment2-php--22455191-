
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q2

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-01"
);

$milk = new FoodItem(
    "Fresh Milk",
    25.00,
    "FD-002",
    "2027-06-30"
);

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);

echo "PRODUCT SUMMARIES:\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nFOOD EXPIRY CHECK:\n";

var_dump($rice->isExpired("2026-12-28"));
var_dump($milk->isExpired("2026-12-28"));

echo "\nSMARTPHONE BEFORE DISCOUNT:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "\nSMARTPHONE AFTER 10% DISCOUNT:\n";
echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECK:\n";

var_dump($phone instanceof Product);

echo "Parent class of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "\nPHONE SKU: " . $phone->getSku() . "\n";

echo "\n===== TESTING COMPLETED =====\n";
