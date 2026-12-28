<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
