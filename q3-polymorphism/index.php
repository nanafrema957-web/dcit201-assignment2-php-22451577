<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 3 - Polymorphism

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

echo "CHECKOUT PAYMENT TEST\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$amount = 200.00;
$totalFees = 0.00;

foreach ($payments as $payment) {

    echo checkout($payment, $amount);
    echo "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nINVALID PHONE NUMBER TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");

} catch (InvalidArgumentException $e) {

    echo "Error caught: " . $e->getMessage() . "\n";
}
