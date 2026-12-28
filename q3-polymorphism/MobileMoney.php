<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0. Got: '$phone'");
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ' ' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
