<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q2 Test

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

echo "=== Q2: Inheritance - Campus Shop Products ===" . PHP_EOL . PHP_EOL;

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$yoghurt = new FoodItem('Ghana Fresh Yoghurt 500ml', 25.50, 'FD-002', '2026-11-30');
$mouse = new ElectronicItem('Wireless Mouse', 150.00, 'EL-101', 12);
$phone = new SmartPhone('Samsung Galaxy A15', 2199.00, 'EL-205', 24, 128);

echo "--- Product summaries ---" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $yoghurt->getSummary() . PHP_EOL;
echo $mouse->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Expiry check (today = $today) ---" . PHP_EOL;
echo $rice->getSku() . ' (expires 2027-06-30) expired? ' . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo $yoghurt->getSku() . ' (expires 2026-11-30) expired? ' . ($yoghurt->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo PHP_EOL . "--- Discount: inherited applyDiscount(), 10% off the phone ---" . PHP_EOL;
echo 'Before: ' . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10.0);
echo 'After:  ' . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Inheritance checks ---" . PHP_EOL;
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'Yes' : 'No') . PHP_EOL;
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . PHP_EOL;
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
echo 'get_parent_class(Product): ' . var_export(get_parent_class(Product::class), true) . PHP_EOL;
