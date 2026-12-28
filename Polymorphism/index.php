
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q3

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "===== CAMPUS SHOP CHECKOUT =====\n\n";

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

// Process all payments
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nTESTING INVALID PHONE NUMBER:\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
