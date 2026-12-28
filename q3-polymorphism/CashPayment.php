<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
