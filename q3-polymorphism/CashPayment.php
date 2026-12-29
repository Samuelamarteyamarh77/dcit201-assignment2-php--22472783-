<?php
//Samuel Amartey-Amarh 22472783

declare(strict_types=1);

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}
