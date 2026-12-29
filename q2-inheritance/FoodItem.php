<?php

declare(strict_types=1);

//Nana Abena Frema Agyemang
//22451577
//Question: 2 - Inheritance

require_once "Product.php";

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $expiryDate
        );

        $errors = DateTimeImmutable::getLastErrors();

        if (
            $date === false ||
            ($errors !== false &&
                ($errors['warning_count'] > 0 ||
                    $errors['error_count'] > 0)) ||
            $date->format('Y-m-d') !== $expiryDate
        ) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}
