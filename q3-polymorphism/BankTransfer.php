<?php

declare(strict_types=1);

require_once "PaymentMethod.php";

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 3 - Polymorphism

class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
