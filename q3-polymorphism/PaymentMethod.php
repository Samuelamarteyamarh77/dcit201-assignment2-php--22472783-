<?php

// samuel Amartey-Amarh 22472783

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
