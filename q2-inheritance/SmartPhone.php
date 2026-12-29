<?php

// Name: YOUR FULL NAME
// Student ID: YOUR STUDENT ID
// Question 2: Inheritance

declare(strict_types=1);

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}
