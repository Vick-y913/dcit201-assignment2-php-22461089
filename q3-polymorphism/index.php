<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3 Test

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// This function only uses the PaymentMethod interface.
// It has no if, switch or instanceof.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== Q3: Polymorphism - Checkout Payment Methods ===" . PHP_EOL . PHP_EOL;

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111 1111 1111 4321'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo '--- Checkout for GHS ' . number_format($amount, 2) . ' ---' . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
echo PHP_EOL . sprintf('Total of all fees: GHS %.2f', $totalFees) . PHP_EOL;

echo PHP_EOL . "--- Network enum cases ---" . PHP_EOL;
foreach (Network::cases() as $network) {
    echo $network->name . ' => ' . $network->value . PHP_EOL;
}

echo PHP_EOL . "--- try/catch: invalid mobile money number ---" . PHP_EOL;
try {
    $badMobile = new MobileMoney(Network::Telecel, '244123456');
    echo 'Invalid number was accepted (wrong): ' . $badMobile->getName() . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "--- try/catch: invalid card number ---" . PHP_EOL;
try {
    $badCard = new CardPayment('1234');
    echo 'Invalid card was accepted (wrong): ' . $badCard->getName() . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}
