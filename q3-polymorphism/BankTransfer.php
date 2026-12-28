<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3

class BankTransfer implements PaymentMethod
{
    private const FLAT_FEE = 3.50;

    public function __construct(
        private string $bankName
    ) {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}
