<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        $digits = preg_replace('/\s+/', '', $cardNumber);
        if ($digits === null || preg_match('/^\d{12,19}$/', $digits) !== 1) {
            throw new InvalidArgumentException("Card number must be 12 to 19 digits. Got: '$cardNumber'");
        }
        $this->cardNumber = $digits;
    }

    public function getName(): string
    {
        return 'Card ****' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
