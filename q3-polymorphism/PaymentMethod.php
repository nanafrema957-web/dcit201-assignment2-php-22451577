<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
