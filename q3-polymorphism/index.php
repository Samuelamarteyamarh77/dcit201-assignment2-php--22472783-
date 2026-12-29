<?php
// Samuel Amartey-Amarh 22472783
declare(strict_types=1);

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() .
        "\nAmount: GHS " . number_format($amount, 2) .
        "\nFee: GHS " . number_format($fee, 2) .
        "\nTotal: GHS " . number_format($total, 2) . "\n";
}

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

// Test all payment methods
echo "CHECKOUT PAYMENT METHODS\n";
echo "------------------------\n";

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200);

    $totalFees = $totalFees + $payment->getFee(200);

    echo "------------------------\n";
}

echo "TOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
