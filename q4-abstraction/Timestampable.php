<?php
declare(strict_types=1);

// ADZINYO VICTORIA | 22461089 | Q4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
